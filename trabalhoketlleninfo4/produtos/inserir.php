<?php
  include_once "../class/categorias.class.php";
  include_once "../class/categoriasDAO.class.php";
  $objCategorias = new categoriasDao();
  $objCategorias = $objCategorias->listar();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="inserir_ok.php" method="post" enctype="multipart/form-data">
        nome:
        <input type="text" name="nome"/>
        <br>
        preço:
        <input type="text" name="preço"/>
        <br>
        id_categoria:
        <select name="id_categoria">
            <?php
               
                foreach($objCategorias as $cadaCategoria){
                    echo "<option value='".$cadaCategoria['id_categorias']."'>".$cadaCategoria['nome']."</option>";
                }
                
            ?>
        </select>
        <br>
        validade:
        <input type="text" name="validade"/>
        <br>
        classificação:
        <input type="text" name="classificação"/>
        <br>
        
        <input type="file" name="imagem[]" multiple />
        <button type="submit">enviar</button>
        <br>
        </form>
        
</body>
</html>