<?php
$server = 'localhost';
$userDb = 'root';
$passDb = "";
$nameDb = "sistema_produtos";
$conexao = mysqli_connect($server, $userDb, $passDb, $nameDb);

function login($conexao){
    if(isset($_POST['login'])){
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = $_POST['senha'];
        if(!empty($email) and !empty($senha)) {
            $sql = "SELECT * FROM usuarios WHERE email = '$email' ";
            $action = mysqli_query($conexao, $sql);
			$retorno = mysqli_fetch_assoc($action);
            if(!empty($retorno['email']) and password_verify($senha, $retorno['senha'])){
                session_start();
                $_SESSION['email'] = $retorno['email'];
				$_SESSION['nome'] = $retorno['nome'];
				$_SESSION['ativa'] = true;
                $_SESSION['nivel'] = $retorno['nivel'];

                if ($_SESSION['nivel'] === 'admin') {
                    header("Location: admin.php"); 
                } else {
                    header("Location: index.php");
                exit();}

            }else{
                echo "Usuário ou senha incorretos!";
            }
        }else{
            echo "Usuário ou senha inválidos!";
        }
    }
}

// Funções de produtos
function buscarCategorias($conexao) {
    $sql = "SELECT * FROM categorias ORDER BY nome ASC";
    $action = mysqli_query($conexao, $sql);
    return mysqli_fetch_all($action, MYSQLI_ASSOC);
}

function buscarProdutos($conexao) {
    $sql = "SELECT p.*, c.nome AS nome_categoria 
            FROM produtos p 
            INNER JOIN categorias c ON p.id_categoria = c.id_categoria 
            ORDER BY p.id_produto DESC";
    $action = mysqli_query($conexao, $sql);
    return mysqli_fetch_all($action, MYSQLI_ASSOC);
}

function buscarProdutoPorId($conexao, $id) {
    $id = filter_var($id, FILTER_VALIDATE_INT);
    $sql = "SELECT * FROM produtos WHERE id_produto = $id";
    $action = mysqli_query($conexao, $sql);
    return mysqli_fetch_assoc($action);
}

function deleteProduto($conexao, $id) {
    $id = filter_var($id, FILTER_VALIDATE_INT);
    
    if (!empty($id)) {
        $sql = "DELETE FROM produtos WHERE id_produto = $id";
        $action = mysqli_query($conexao, $sql);
        
        if ($action) {
            header("Location: admin.php");
            exit();
        } else {
            echo "<script>alert('Erro ao deletar produto!'); window.location.href='admin.php';</script>";
        }
    }
}

// Funções de usuário
function insertUser($conexao){
    if (isset($_POST['cadastrar'])){
        $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = $_POST['senha'];
        $validate_senha = $_POST['validate_senha'];

        if (empty($nome) || empty($email) || empty($senha) || empty($validate_senha)) {
            echo "Preencha os campos corretamente.";
        } elseif ($senha !== $validate_senha) {
            echo "As senhas não coincidem!";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nome, email, senha, data) VALUES ('$nome', '$email', '$senhaHash', NOW())";
            $action = mysqli_query($conexao, $sql);
            
            if ($action) {
                echo "Usuário inserido com sucesso!";
                header("refresh: 2; url=login.php");
            } else {
                echo "Erro ao inserir.";
            }
        }
    }
}

function buscarUsuarios($conexao) {
    $sql = "SELECT id_usuario, nome, email, nivel, data FROM usuarios ORDER BY nome ASC";
    $action = mysqli_query($conexao, $sql);
    return mysqli_fetch_all($action, MYSQLI_ASSOC);
}

function uploadImagemProduto($arquivo) {
    if (!isset($arquivo) || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // Nenhum arquivo enviado
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        return false; // Erro no envio
    }

    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        return false; // Extensão inválida
    }

    $nomeUnico = uniqid('prod_', true) . '.' . $extensao;
    $destino = __DIR__ . '/uploads/' . $nomeUnico;

    if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
        return $nomeUnico;
    }

    return false;
}

function insertProduto($conexao) {
    if (isset($_POST['cadastrar_produto'])) {
        $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
        $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
        $preco = str_replace(',', '.', $_POST['preco']);
        $id_categoria = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);

        if (empty($nome) || empty($preco) || empty($id_categoria)) {
            echo "<div class='alert alert-warning'>Preencha os campos obrigatórios (Nome, Preço e Categoria).</div>";
            return;
        }

        $imagem = null;
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
            $imagem = uploadImagemProduto($_FILES['imagem']);
            if ($imagem === false) {
                echo "<div class='alert alert-danger'>Erro no upload da imagem. Use JPG, JPEG, PNG ou WEBP.</div>";
                return;
            }
        }

        $imagemSql = $imagem ? "'" . mysqli_real_escape_string($conexao, $imagem) . "'" : "NULL";

        $sql = "INSERT INTO produtos (nome, descricao, imagem, preco, id_categoria, data) 
                VALUES ('$nome', '$descricao', $imagemSql, '$preco', '$id_categoria', CURDATE())";

        $action = mysqli_query($conexao, $sql);

        if ($action) {
            header("Location: admin.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Erro ao inserir produto.</div>";
        }
    }
}

function updateProduto($conexao) {
    if (isset($_POST['atualizar_produto'])) {
        $id_produto = filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);
        $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
        $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
        $preco = str_replace(',', '.', $_POST['preco']);
        $id_categoria = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);

        if (empty($nome) || empty($preco) || empty($id_categoria)) {
            echo "<div class='alert alert-warning'>Preencha os campos obrigatórios.</div>";
            return;
        }

        $produtoAtual = buscarProdutoPorId($conexao, $id_produto);
        $imagem = $produtoAtual['imagem'] ?? null;

        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
            $novaImagem = uploadImagemProduto($_FILES['imagem']);
            if ($novaImagem === false) {
                echo "<div class='alert alert-danger'>Erro no upload da nova imagem. Use JPG, JPEG, PNG ou WEBP.</div>";
                return;
            }

            if (!empty($imagem)) {
                $caminhoAntigo = __DIR__ . '/uploads/' . $imagem;
                if (file_exists($caminhoAntigo)) {
                    unlink($caminhoAntigo);
                }
            }

            $imagem = $novaImagem;
        }

        $imagemSql = $imagem ? "'" . mysqli_real_escape_string($conexao, $imagem) . "'" : "NULL";

        $sql = "UPDATE produtos 
                SET nome = '$nome', descricao = '$descricao', imagem = $imagemSql, preco = '$preco', id_categoria = '$id_categoria' 
                WHERE id_produto = $id_produto";

        $action = mysqli_query($conexao, $sql);

        if ($action) {
            header("Location: admin.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Erro ao atualizar produto.</div>";
        }
    }
}