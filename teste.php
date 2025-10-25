<?php
require_once 'config.php';
if(!isset($_SESSION['usuario'])){ header("Location: login.php"); exit; }
$usuario=$_SESSION['usuario'];
if($usuario['tipo']!='admin' && $usuario['tipo']!='anunciante'){ die('Acesso negado'); }

if($_SERVER["REQUEST_METHOD"]==='POST'){
    $nome=trim($_POST['nome']);
    $descricao=trim($_POST['descricao']);
    $preco=floatval($_POST['preco']);

    if(isset($_FILES['imagem']) && $_FILES['imagem']['error']==0){
        $ext=strtolower(pathinfo($_FILES['imagem']['name'],PATHINFO_EXTENSION));
        if($ext==='png'||$ext==='jpg'||$ext==='jpeg'||$ext==='pdf'){
            $nomeArquivo='uploads/'.uniqid().'.'.$ext;
            move_uploaded_file($_FILES['imagem']['tmp_name'],$nomeArquivo);
        } else {
            $erro="Apenas PNG, JPG ou PDF são permitidos!";
        }
    }

    if(empty($erro)){
        $stmt=$conn->prepare("INSERT INTO produtos (nome, descrição, preço, imagem) VALUES (?,?,?,?)");
        $stmt->bind_param("ssds",$nome,$descricao,$preco,$nomeArquivo);
        if($stmt->execute()){
            echo "<script>alert('Produto cadastrado!'); window.location='listar_produtos.php';</script>";
            exit;
        }else $erro=$stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Anunciar Produto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card p-4 shadow-sm mx-auto" style="max-width: 500px;">
<h3 class="text-center mb-3">Anunciar Produto</h3>
<?php if(!empty($erro)) echo "<div class='alert alert-danger'>$erro</div>"; ?>
<form method="POST" enctype="multipart/form-data">
<input type="text" name="nome" class="form-control mb-3" placeholder="Nome do produto" required>
<textarea name="descricao" class="form-control mb-3" placeholder="Descrição" required></textarea>
<input type="number" step="0.01" name="preco" class="form-control mb-3" placeholder="Preço" required>
<input type="file" name="imagem" class="form-control mb-3" required>
<button type="submit" class="btn btn-success w-100">Cadastrar</button>
</form>
<p class="text-center mt-3"><a href="listar_produtos.php">Voltar</a></p>
</div>
</div>
</body>
</html>
