<?php 
    include 'process.php';

    add_task();

    if (isset($_GET['remove_index'])) {
        remove_task($_GET['remove_index']);
        header("location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    if (isset($_GET['exportar_json'])){
        export_list();
    }

    if (isset($_POST['importar'])){
        import_json();
        header("location: " . $_SERVER['PHP_SELF']);
        exit();
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>List to-do</header>
    <div>
        <form action="" method="post">
            <label for="">Digite sua task</label>
            <input type="text" name="task" id="idtask">
            <input type="submit" value="Enviar">
        </form>
    </div>
    <div>
        <form method="get">
            <button type="submit" name = "exportar_json">Exportar JSON</button>
        </form>

        <form method="post" enctype="multipart/form-data">
            <input type="file" name="arquivo_json" accpet = ".json" required>
            <button type="submit" name = "importar">Importar JSON</button>
        </form>
    </div>
    <div>
        <?php
        echo create_list()
        ?>
    </div>
</body>
</html>