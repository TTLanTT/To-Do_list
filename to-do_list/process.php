<?php 
    session_start();
    
//verificação de existencia de lista
    if (!isset($_SESSION['lista'])) {
        $_SESSION['lista'] = [];
    }
//adiconar tarefa
    function add_task(){
        //verificação se existe valor no $_POST
        if (isset($_POST['task']) && $_POST['task'] != '') {
            //tirando espaços do final e inicio
            $task = $_POST['task'];
            $TrueTask = trim($task);
            //adicionando a lista
            $_SESSION['lista'][] = htmlspecialchars($TrueTask);
        }
    }

//remove uma tarefa
   function remove_task($index){
    //verifica se a tarefa esta presente
        if (isset($_SESSION['lista'][$index])) {
            //remove a tarefa
            unset($_SESSION['lista'][$index]);
        //reorganiza o array
        $_SESSION['lista'] = array_values($_SESSION['lista']);
        }
}


//criação de lista
    function create_list() {
        //inicia a lista
        $HTML = "<ul>";
        //inicializa a variável para os itens da lista
        $list_items = "";
        //percorre o array para concatenar com um <li> e um link para exclusão
        foreach ($_SESSION['lista'] as $index => $tasks) {
            $list_items .= "<li>$tasks <a href='?remove_index=$index'>Excluir</a></li>";
        }

        //gera a lista
        $HTML .= $list_items . "</ul>";
        return $HTML;
    }

//exportar json
    function export_list(){
        if (isset($_SESSION['lista'])) {
            header('Content-Type: application/json');
            header('Content-Disposition: attachment; filename = "todo_list.json"');
            echo json_encode($_SESSION['lista']);
            exit();
        }
    }

//importar json
    function import_json(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['arquivo_json'])) {
            
            echo "<pre>Arquivo recebido";
            print_r($_FILES['arquivo_json']);
            echo "</pre>";

            $arquivo = $_FILES['arquivo_json']['tmp_name'];
            $conteudo = file_get_contents($arquivo);
            
            echo "<pre>Conteudo do arquivo: ";
            var_dump($conteudo);
            echo "</pre>";

            $dados = json_decode($conteudo, true);

            echo "<pre>Dados decodificados: ";
            var_dump($dados);
            echo "</pre>";

            if (is_array($dados)) {
                $_SESSION['lista'] = $dados;
                echo "<p style= 'color: green; '>Lista importada com sucesso!</p>";
            } else {
                echo "<p style= 'color: red; '>Erro: O arquivo não contém um JSON válido</p>";
            }
        } else {
            header('location: ' . $_SERVER['PHP_SELF']);
        }
    }
