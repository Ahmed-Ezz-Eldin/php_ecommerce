    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>


    <script>

        $(".view_ms").click(function() {
            let btn = $(this);
            let msgId = btn.data("id");
       
       $.post("functions/messages/update.php", { id: msgId }, function(response) {
        if(response == "success") {
            // Update the UI to "Read" instantly
             btn.closest("tr").find(".td-msg").html('<span class="badge badge-soft-success">Read</span>')
        }
    });
           
        })
    </script>
</body>
</html>

