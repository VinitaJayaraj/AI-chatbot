$(document).ready(function () {
    $("#user-input-form").submit(function (event) {
        event.preventDefault();
        let userMessage = $("#user-input").val().trim();

        if (userMessage === "") return;

        // Append user message to chat
        $("#chatbox").append("<p><strong>You:</strong> " + userMessage + "</p>");
        $("#user-input").val(""); // Clear input field

        // Send user message to chatbot PHP
        $.ajax({
            url: "chatbot_process.php",
            type: "POST",
            data: { message: userMessage },
            success: function (response) {
                $("#chatbox").append("<p><strong>Chatbot:</strong> " + response + "</p>");
                $("#chatbox").scrollTop($("#chatbox")[0].scrollHeight); // Auto-scroll
            },
            error: function () {
                $("#chatbox").append("<p><strong>Chatbot:</strong> Error in response.</p>");
            }
        });
    });
});
