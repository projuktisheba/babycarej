$("#view, #view_all").on("click", function() {
    var serial_number = document.getElementById("serial_number").value.trim();
    var view_all = (this.id == "view_all") ? 'yes' : 'no';

    $(".box").append('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
    
    $.post("show_warrenty_items_report", {serial_number: serial_number, view_all: view_all})
        .done(function(result) {
            $("#tbodyid").empty().append(result); // Populate table with results
            $(".overlay").remove(); // Remove the overlay
        })
        .fail(function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            alert('An error occurred while processing your request. Please try again.');
            $(".overlay").remove(); // Remove the overlay
        });
});
