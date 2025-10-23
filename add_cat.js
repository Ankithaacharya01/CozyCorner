document.getElementById("categoryForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent form submission
    var formData = new FormData(this);

    // Make AJAX request to handle form submission
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "category.php", true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            alert(xhr.responseText); // Show response from server
        } else {
            alert('Error occurred: ' + xhr.statusText);
        }
    };
    xhr.send(formData);
});
