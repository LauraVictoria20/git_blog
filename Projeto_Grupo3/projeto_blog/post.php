<?php
// Inclui os arquivos necessários (header, data/posts, post, data/categoria)
 include_once "templates/header.php";
 include_once "data/posts.php";
 include_once "post.php";
 include_once "data/categoria.php";


// Verifica se o id foi passado na URL
if(isset($_GET['id'])){
    $id = $_GET['id']; // Se o ID existir, armazena o valor
} else{
    $id = null; // Caso contrário, define como nulo
}

//Busca o post correspondente ao ID informado
if($id !== null && isset($posts[$id])){
    $post = $posts[$id]; // Post encontrado
} else{
    $post = null; // Caso o ID não exista, evita erro
}
?>

<body class= "corpo-introducao">
   <div class = "container-lermais">
        <?php if($post): ?>
            <!--Verifica se o post existe antes de exibir-->
        <div class= "pagina-lermais">
            <!--Exibe o título e descrição do post-->
            <h1> <?php echo $post ["title"];?> </h1>
            <p class="descricao"> <?php echo $post["description"]; ?> </p>

            <!--Imagem principal do post-->
            <img src="<?php echo $post["img"]; ?>" class="img-fluid mb-3" alt="<?php echo $post["title"]; ?>">
        </div>

        <!--Conteúdo principal do post-->
        <div class = "conteudo-contato">
            <p><?php echo $post["conteudo"]; ?></p>
        </div>

        <!--Seção de tags do post-->
        <div class= "tag-cat">
            <!--Título da área de tags-->
            <div class = "tags">
                <h5>Tags:</h5>

                <!--Percorre todas as tags e exibe uma por uma-->
                <?php foreach($post["tags"] as $tag): ?>
                    <span class="badge bg-primary"><?php echo $tag; ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <!--Seção de Categorias-->
        <div class = "category">
            <div class = "col-3">
                <h5 class="mt-3">Categorias:</h5>
                
                <!--Percorre todas as categorias-->
                <?php foreach($categorias as $categoria): ?>
                    <a href="#"><?php echo $categoria; ?></a>
                <?php endforeach; ?>

                <?php endif; ?>
            </div>
        </div>
    </div>
       
   

</body>

<!--Incluindo o footer em post.php-->
<?php 
include "templates/footer.php"; 
?>


