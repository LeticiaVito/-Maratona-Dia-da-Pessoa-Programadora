
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>
<body>
    <h1>Cadastro 
    </h1>
    <form action="processa_cadastro_do_index.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required><br><br>

        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha" required><br><br>

        <button type="submit">Cadastrar</button>
        
    </form>
    <section>
        <p>Já tem cadastro? <a href="login_caso_tenha_cadastro.php">Clique aqui para fazer login</a></p>
    <!-- fazar um link que redirecione para a pagina de login caso ja tenha cadastro-->


    

     
   

   </section>








</body>
</html>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: #8B4513;
    }
    h1 {
        color: #333;
    }
    form {
        max-width: 300px;
    }
    label {
        display: block;
        margin-bottom: 5px;
    }
    input {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        border: 1px solid #8B4513;
        border-radius: 4px;
    }
    button {
        padding: 10px 15px;
        background-color: #8B4513;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    button:hover {
        background-color: #8B4513;
    }

   /* colocar no meio com o fundinho preto*/
    form {
        background-color: #ffffffff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin: auto ;
    }
    /*titulo centralizado*/
    h1 {
        text-align: center;
        color: #ffffffff;
        font-family: Verdana, Geneva, Tahoma, sans-serif;
   font-size: 50px;
   }

   section p a {
        color: #fff;
        background-color: #000000ff;
        padding: 8px 16px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: bold;
     
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        display: inline-block;
    }

    section p a:hover {
        background-color: #fff;
        color: #8B4513;
        border: 1px solid #8B4513;
    }
</style>



