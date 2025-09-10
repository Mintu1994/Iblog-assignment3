 // Simple script to toggle sidebar on mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }

        
        // Tab functionality
        function showTab(tabName) {
            // Hide all tab content
            document.getElementById('general').classList.add('hidden');
            document.getElementById('seo').classList.add('hidden');
            document.getElementById('social').classList.add('hidden');
            document.getElementById('notifications').classList.add('hidden');
            
            // Remove active class from all tabs
            document.getElementById('general-tab').classList.remove('border-indigo-500', 'text-indigo-600');
            document.getElementById('seo-tab').classList.remove('border-indigo-500', 'text-indigo-600');
            document.getElementById('social-tab').classList.remove('border-indigo-500', 'text-indigo-600');
            document.getElementById('notifications-tab').classList.remove('border-indigo-500', 'text-indigo-600');
            
            // Show selected tab content
            document.getElementById(tabName).classList.remove('hidden');
            
            // Add active class to selected tab
            document.getElementById(tabName + '-tab').classList.add('border-indigo-500', 'text-indigo-600');
        }