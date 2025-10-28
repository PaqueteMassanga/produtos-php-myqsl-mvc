$(document).ready(function(){
    $("#loginForm").submit(function(e){
        e.preventDefault();

        $.ajax({
            url: "../../app/controller/UserController.php",
            type: "POST",
            data: {
                email: $("#email").val(),
                senha: $("#senha").val()
            },
            dataType: "json",
            success: function(response){
                if(response.status === "success"){
                    $("#resultado").html("<p style='color:green;'>Login efetuado!</p>");
                } else {
                    $("#resultado").html("<p style='color:red;'>" + response.message + "</p>");
                }
            },
            error: function(){
                $("#resultado").html("<p style='color:red;'>Erro na comunicação com o servidor.</p>");
            }
        });
    });
});
