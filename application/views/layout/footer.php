<div class="footer">
    Powered by umrmaulana
</div>
</div> <!-- .main -->
</div> <!-- .main-content-area -->
</div> <!-- .wrapper -->

<script>
    // Sidebar Dropdown Logic
    var dropdown = document.getElementsByClassName("dropdown-btn");
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function () {
            this.classList.toggle("active");
            var dropdownContent = this.nextElementSibling;
            if (dropdownContent.style.display === "block") {
                dropdownContent.style.display = "none";
            } else {
                dropdownContent.style.display = "block";
            }
        });
    }
</script>
</body>

</html>