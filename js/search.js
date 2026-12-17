function searchProduct()
{
    var value = document.getElementById("searchInput").value;
    var category = document.getElementById("categoryFilter").value;
    var type = document.getElementById("typeFilter").value;
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function()
    {
        if(xhr.readyState == 4 && xhr.status == 200)
        {
            document.getElementById("allProducts").innerHTML = xhr.responseText;
        }
    };
    xhr.open("POST", "search.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("value=" + encodeURIComponent(value) + "&category=" + encodeURIComponent(category) + "&type=" + encodeURIComponent(type));
}
