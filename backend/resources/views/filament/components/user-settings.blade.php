@if(auth()->check())
@php
    $adminSettingsService = app(\App\Application\Admin\Services\AdminSettingsService::class);
    $settings = $adminSettingsService->getAdminSettings(auth()->user());
    $sidebarCollapsed = $settings['admin_sidebar_collapsed'] ?? false;
@endphp

<script>
(function() {
    const sidebarCollapsed = {{ $sidebarCollapsed ? 'true' : 'false' }};
    const storageKey = 'sidebarCollapsed-admin';
    
    function applySidebarPreference() {
        // Wait for DOM and Alpine to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', applySidebarPreference);
            return;
        }
        
        // Wait for Alpine to initialize
        if (window.Alpine) {
            setupSidebar();
        } else {
            document.addEventListener('alpine:init', setupSidebar);
        }
        
        // Fallback after a delay
        setTimeout(setupSidebar, 500);
    }
    
    function setupSidebar() {
        // Find sidebar toggle button
        const toggleBtn = document.querySelector('button[aria-label*="sidebar"]') ||
                         document.querySelector('[x-on\\:click*="sidebar"]') ||
                         document.querySelector('button[data-sidebar-toggle]') ||
                         document.querySelector('[class*="sidebar-toggle"]');
        
        // Find sidebar element
        const sidebarElement = document.querySelector('[x-data*="sidebar"]')?.closest('aside') ||
                              document.querySelector('aside.fi-sidebar') ||
                              document.querySelector('aside[class*="sidebar"]');
        
        if (!sidebarElement) return;
        
        if (sidebarCollapsed) {
            // Allow collapsing - set localStorage and collapse if not already collapsed
            localStorage.setItem(storageKey, 'true');
            
            // Ensure sidebar is collapsed
            if (toggleBtn && !sidebarElement.classList.contains('fi-sidebar-collapsed')) {
                const currentState = localStorage.getItem(storageKey) === 'true';
                if (currentState && sidebarElement && !sidebarElement.classList.contains('fi-sidebar-collapsed')) {
                    toggleBtn.click();
                }
            }
        } else {
            // Prevent collapsing - always ensure sidebar is expanded
            localStorage.setItem(storageKey, 'false');
            
            // Ensure sidebar is expanded
            if (sidebarElement.classList.contains('fi-sidebar-collapsed')) {
                if (toggleBtn) {
                    toggleBtn.click();
                }
            }
            
            // Disable/hide the toggle button
            if (toggleBtn) {
                toggleBtn.style.display = 'none';
                toggleBtn.style.visibility = 'hidden';
                toggleBtn.disabled = true;
                toggleBtn.setAttribute('disabled', 'disabled');
                
                // Prevent clicks
                toggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }, true);
            }
            
            // Prevent manual collapse via other means
            const observer = new MutationObserver(function(mutations) {
                if (sidebarElement.classList.contains('fi-sidebar-collapsed')) {
                    sidebarElement.classList.remove('fi-sidebar-collapsed');
                    localStorage.setItem(storageKey, 'false');
                }
            });
            
            observer.observe(sidebarElement, {
                attributes: true,
                attributeFilter: ['class']
            });
        }
    }
    
    // Initialize
    applySidebarPreference();
})();
</script>
@endif
