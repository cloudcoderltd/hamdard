<script>
    console.log("heeelo texting");
    $("#searchButton").on("click", function() {
        const query = $.trim($("#searchInput").val());                
        $.ajax({
            url: "<?=$API_URL;?>/api/products/all-info?title=" + encodeURIComponent(query),
            method: "GET",
            success: function(response) {
                var items= response.data && response.data.items ? response.data.items : [];
                if (items.length > 0) {
                    window.location.href = `./product?search=${encodeURIComponent(query)}`;
                }else{
                    searchPhysician(query);
                }
                // Handle the search results here (e.g., display them on the page)
                // console.log("Search results:", response);
            },
            error: function(error) {
                console.error("Error during search:", error);
                swal.fire({ icon: 'error', title: 'Search error', text: "An error occurred while searching. Please try again." });  
            }
        });
        
        // if (query.trim() !== "") {
        //     window.location.href = `./search?s=${encodeURIComponent(query)}`;
        // }
    });
    function searchPhysician(query) {
        $.ajax({
            url: "<?=$API_URL;?>/api/doctors/all-info?name=" + encodeURIComponent(query),
            method: "GET",
            success: function(response) {
                var physicians = response.data && response.data.items ? response.data.items : [];
                if (physicians.length > 0) {
                    window.location.href = `./physician?search=${encodeURIComponent(query)}`;
                } else {
                    searchHealthcareCenters(query);
                    // Swal.fire({ icon: 'info', title: 'No results found', text: "No products or physicians found matching your search." });
                }
                // console.log("Physician search results:", response);
            },
            error: function(error) {
                console.error("Error during physician search:", error);
                swal.fire({ icon: 'error', title: 'Search error', text: "An error occurred while searching. Please try again." }); 
            }
        });
    }
    function searchHealthcareCenters(query) {
        $.ajax({
            url: "<?=$API_URL;?>/api/healthcare/all-info?name=" + encodeURIComponent(query),
            method: "GET",
            success: function(response) {
                var centers = response.data && response.data.items ? response.data.items : [];
                if (centers.length > 0) {
                    window.location.href = `./healthcare-center?search=${encodeURIComponent(query)}`;
                } else {
                    Swal.fire({ icon: 'info', title: 'No results found', text: "No products, physicians, or healthcare centers found matching your search." });
                }
                // console.log("Healthcare center search results:", response);
            },
            error: function(error) {
                console.error("Error during healthcare center search:", error);
                swal.fire({ icon: 'error', title: 'Search error', text: "An error occurred while searching. Please try again." });  
            }
        });
    }
</script>