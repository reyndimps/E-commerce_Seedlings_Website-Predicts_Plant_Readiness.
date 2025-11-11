<!-- Mobile Search -->
<div class="mb-6">
    <div class="relative">
        <input 
            id="globalSearchMobile" 
            type="text" 
            placeholder="Search plants..." 
            class="w-full px-4 py-3 pl-11 pr-4 text-sm bg-gray-50/80 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500"
        >
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <i class="fas fa-search text-gray-400 text-sm"></i>
        </div>
    </div>
</div>

<script>
// Mobile Search Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Bind search functionality to mobile search input
    bindMobileSearch(document.getElementById('globalSearchMobile'));
});

function bindMobileSearch(searchInput) {
    if (!searchInput) return;
    
    // Handle Enter key press
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            const term = (e.target.value || '').trim();
            if (term) {
                // If we're already on shop-plants page, use the search input directly
                if (window.location.pathname === '/shop-plants') {
                    // Set the search term and trigger filtering
                    searchInput.value = term;
                    if (typeof applyFilters === 'function') {
                        applyFilters();
                    }
                } else {
                    // Redirect to shop-plants with search term
                    window.location.href = '/shop-plants?q=' + encodeURIComponent(term);
                }
            }
        }
    });
    
    // Handle real-time search on shop-plants page
    if (window.location.pathname === '/shop-plants') {
        searchInput.addEventListener('input', function() {
            if (typeof applyFilters === 'function') {
                applyFilters();
            }
        });
    }
}
</script>
