function searchItems() {
    var searchText = document.getElementById("searchInput").value.toLowerCase();
    var categoryLinks = document.querySelectorAll(".category-link");

    categoryLinks.forEach(function(categoryLink) {
        var categoryName = categoryLink.querySelector("b").innerText.toLowerCase();

        if (categoryName.includes(searchText)) {
            categoryLink.style.display = "block";
        } else {
            categoryLink.style.display = "none";
        }
    });
}

function toggleSearch() {
    var searchBar = document.getElementById("searchBar");
    searchBar.style.display = (searchBar.style.display === "block") ? "none" : "block";
}

window.onload = function() {
    document.getElementById("searchInput").value = "";
};
