package actions

import (
	"encoding/json"
	"fmt"
	"io"
	"os"
	"os/user"
	"path/filepath"
	"sort"
	"strings"
	"syscall"
	"time"
)

// --- Structs ---

type FileParams struct {
	User      string `json:"user"`
	Path      string `json:"path"`
	Content   string `json:"content,omitempty"` // For write
	NewPath   string `json:"new_path,omitempty"` // For rename/move
	Mode      string `json:"mode,omitempty"`    // For chmod (e.g. "0755")
	Recursive bool   `json:"recursive,omitempty"`
	Offset    int64  `json:"offset,omitempty"`
	Limit     int64  `json:"limit,omitempty"`
	Append    bool   `json:"append,omitempty"`
}

type FileEntry struct {
	Name     string `json:"name"`
	Type     string `json:"type"` // "file", "dir", "symlink"
	Size     int64  `json:"size"`
	Perms    string `json:"perms"`
	ModTime  string `json:"mod_time"`
	Owner    string `json:"owner"`
	MimeType string `json:"mime_type,omitempty"`
}

type FileListResponse struct {
	Path        string      `json:"path"`
	Entries     []FileEntry `json:"entries"`
	TotalFiles  int         `json:"total_files"`
	TotalDirs   int         `json:"total_dirs"`
	TotalSize   int64       `json:"total_size"`
}

// --- Configuration ---

// resolvePath enforces tenant isolation
// Returns: (absolute_system_path, error)
func resolvePath(username, virtualPath string) (string, error) {
	// 1. Sanitize user input
	if username == "" {
		return "", fmt.Errorf("user required")
	}
	
	// 2. Determine Tenant Root
	var tenantRoot string
	
	if username == "admin" {
		// Admin user maps to root and sees the whole filesystem
		tenantRoot = "/"
	} else {
		u, err := user.Lookup(username)
		if err != nil {
			return "", fmt.Errorf("user lookup failed: %v", err)
		}
		tenantRoot = u.HomeDir
	}

	// Ensure tenant root exists
	if _, err := os.Stat(tenantRoot); os.IsNotExist(err) {
		return "", fmt.Errorf("home directory not found: %s", tenantRoot)
	}

	// 3. Clean and Join Path
	cleanPath := filepath.Clean(virtualPath)
	if strings.HasPrefix(cleanPath, "/") {
		cleanPath = cleanPath[1:]
	}
	
	realPath := filepath.Join(tenantRoot, cleanPath)
	
	// 4. Prevent Traversal (Escape Check)
	if !strings.HasPrefix(realPath, tenantRoot) {
		return "", fmt.Errorf("access denied: path outside tenant root")
	}

	return realPath, nil
}

// --- Actions ---

func ListFiles(paramsRaw json.RawMessage) (any, error) {
	var p FileParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	realPath, err := resolvePath(p.User, p.Path)
	if err != nil {
		return nil, err
	}

	entries, err := os.ReadDir(realPath)
	if err != nil {
		return nil, fmt.Errorf("failed to read dir: %v", err)
	}

	var response FileListResponse
	response.Path = p.Path
	if !strings.HasPrefix(response.Path, "/") {
		response.Path = "/" + response.Path
	}

	for _, entry := range entries {
		info, err := entry.Info()
		if err != nil {
			continue
		}

		fType := "file"
		if entry.IsDir() {
			fType = "dir"
			response.TotalDirs++
		} else {
			response.TotalFiles++
			response.TotalSize += info.Size()
		}
		if info.Mode()&os.ModeSymlink != 0 {
			fType = "symlink"
		}

		// Get Owner
		owner := ""
		if stat, ok := info.Sys().(*syscall.Stat_t); ok {
			uid := fmt.Sprint(stat.Uid)
			if u, err := user.LookupId(uid); err == nil {
				owner = u.Username
			} else {
				owner = uid
			}
		}

		response.Entries = append(response.Entries, FileEntry{
			Name:    entry.Name(),
			Type:    fType,
			Size:    info.Size(),
			Perms:   info.Mode().String(),
			ModTime: info.ModTime().Format(time.RFC3339),
			Owner:   owner,
		})
	}

	// Sort: Dirs first, then files
	sort.Slice(response.Entries, func(i, j int) bool {
		if response.Entries[i].Type == "dir" && response.Entries[j].Type != "dir" {
			return true
		}
		if response.Entries[i].Type != "dir" && response.Entries[j].Type == "dir" {
			return false
		}
		return response.Entries[i].Name < response.Entries[j].Name
	})

	return response, nil
}

func ReadFile(paramsRaw json.RawMessage) (any, error) {
	var p FileParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	realPath, err := resolvePath(p.User, p.Path)
	if err != nil {
		return nil, err
	}

	f, err := os.Open(realPath)
	if err != nil {
		return nil, err
	}
	defer f.Close()

	info, err := f.Stat()
	if err != nil {
		return nil, err
	}

	// Chunk size logic
	chunkSize := p.Limit
	if chunkSize <= 0 {
		chunkSize = 2 * 1024 * 1024 // Default 2MB
	}
	if chunkSize > 10*1024*1024 {
		chunkSize = 10 * 1024 * 1024 // Hard cap 10MB
	}

	// Safety for non-chunked reads of huge files
	if p.Offset == 0 && p.Limit == 0 && info.Size() > chunkSize {
		return nil, fmt.Errorf("file too large (%d bytes). Use offset/limit to read in chunks", info.Size())
	}

	if p.Offset > 0 {
		if _, err := f.Seek(p.Offset, 0); err != nil {
			return nil, err
		}
	}
	
	buf := make([]byte, chunkSize)
	n, err := f.Read(buf)
	if err != nil && err != io.EOF {
		return nil, err
	}

	return string(buf[:n]), nil
}

func WriteFile(paramsRaw json.RawMessage) (any, error) {
	var p FileParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	realPath, err := resolvePath(p.User, p.Path)
	if err != nil {
		return nil, err
	}

	flag := os.O_WRONLY | os.O_CREATE | os.O_TRUNC
	if p.Append {
		flag = os.O_WRONLY | os.O_CREATE | os.O_APPEND
	}

	f, err := os.OpenFile(realPath, flag, 0644)
	if err != nil {
		return nil, err
	}
	defer f.Close()

	if _, err := f.WriteString(p.Content); err != nil {
		return nil, err
	}

	return map[string]string{"status": "ok"}, nil
}

func MakeDir(paramsRaw json.RawMessage) (any, error) {
	var p FileParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	realPath, err := resolvePath(p.User, p.Path)
	if err != nil {
		return nil, err
	}

	if err := os.MkdirAll(realPath, 0755); err != nil {
		return nil, err
	}

	return map[string]string{"status": "ok"}, nil
}

func DeleteFile(paramsRaw json.RawMessage) (any, error) {
	var p FileParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	realPath, err := resolvePath(p.User, p.Path)
	if err != nil {
		return nil, err
	}

	if err := os.RemoveAll(realPath); err != nil {
		return nil, err
	}

	return map[string]string{"status": "ok"}, nil
}

func RenameFile(paramsRaw json.RawMessage) (any, error) {
	var p FileParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	oldPath, err := resolvePath(p.User, p.Path)
	if err != nil {
		return nil, err
	}

	newPath, err := resolvePath(p.User, p.NewPath)
	if err != nil {
		return nil, err
	}

	if err := os.Rename(oldPath, newPath); err != nil {
		return nil, err
	}

	return map[string]string{"status": "ok"}, nil
}

func ChmodFile(paramsRaw json.RawMessage) (any, error) {
	var p FileParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	realPath, err := resolvePath(p.User, p.Path)
	if err != nil {
		return nil, err
	}

	// Parse mode (e.g. "0755")
	var mode os.FileMode
	if _, err := fmt.Sscanf(p.Mode, "%o", &mode); err != nil {
		return nil, fmt.Errorf("invalid mode format")
	}

	if err := os.Chmod(realPath, mode); err != nil {
		return nil, err
	}

	return map[string]string{"status": "ok"}, nil
}
