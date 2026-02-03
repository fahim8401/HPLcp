# HPLpanel Production Build

This directory contains the production build of HPLpanel.

## Installation

1. Transfer this `dist` directory to your target server (e.g., via SCP).
2. Run the installer as root:

```bash
cd dist
sudo ./install.sh
```

## Contents

- `paneld`: The compiled Go backend daemon.
- `panel-ui/`: The Laravel frontend with compiled assets (Vue/Vite) and vendor dependencies.
- `install.sh`: Automated installation script for Ubuntu 22.04/24.04.

## Requirements

- Ubuntu 22.04 LTS or 24.04 LTS
- Root access
