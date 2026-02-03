
<script>
    function wordpressManager(websiteId) {
        return {
            loading: true,
            installModalOpen: false,
            installing: false,
            installError: '',
            wpInfo: {
                installed: false,
                version: '',
                db_name: '',
                db_user: '',
                table_prefix: '',
                debug_mode: false
            },
            installForm: {
                title: 'My WordPress Site',
                admin_user: 'admin',
                admin_pass: '',
                admin_email: 'admin@' + window.location.hostname
            },

            async detectWordPress() {
                this.loading = true;
                try {
                    const response = await fetch(`/websites/${websiteId}/wordpress/detect`);
                    const data = await response.json();
                    
                    if (data.error) {
                        console.error('Detection error:', data.error);
                        // Optionally show error toast
                    } else {
                        this.wpInfo = data;
                    }
                } catch (e) {
                    console.error('Fetch error:', e);
                } finally {
                    this.loading = false;
                }
            },

            async installWordPress() {
                this.installing = true;
                this.installError = '';
                
                try {
                    const response = await fetch(`/websites/${websiteId}/wordpress/install`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(this.installForm)
                    });
                    
                    const data = await response.json();
                    
                    if (data.error) {
                        this.installError = data.error;
                    } else {
                        // Success!
                        this.installModalOpen = false;
                        this.detectWordPress(); // Refresh status
                        alert('WordPress installed successfully! (Mock)');
                    }
                } catch (e) {
                    this.installError = 'Installation request failed.';
                } finally {
                    this.installing = false;
                }
            },
            
            init() {
                // We can lazy load, or load immediately. 
                // Since this component is inside x-if/x-show that might not run init until shown? 
                // Alpine x-data inits immediately. Let's not auto-detect on page load to save resources,
                // but rely on the tab click trigger `detectWordPress()` in the button.
                // However, the tab button calls detectWordPress(), so we are good.
            }
        }
    }
</script>
@endsection
