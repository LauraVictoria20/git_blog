<?php
// Inclui o header (menu, navbar, etc) do site
include_once "templates/header.php";
// Inclui a lógica usada em posts
include_once "post.php";
// Inclui o array de posts
include_once "data/posts.php";
// Inclui o array de categorias
include_once "data/categoria.php";
?>


<html>
  <body>
  
 <main class= "corpo-tudo">
     <!--Cabeçalho da página principal-->
    <section class="text-center">
      <div class="container-header  ">
        <!--Título principal do blog-->
        <h1 class="jumbotron-heading">BLOG TECHCODE</h1>
        <!--Subtítulo descritivo-->
        <p class="lead">O SEU BLOG DE PROGRAMAÇAO</p>
      </div>
    
    <!-- IMAGEM DE DESTAQUE -->
    <div>
      <figure class="figure">
        <!--Imagem principal da página-->
        <img src="img/img_1.jpg" class="figure-img img-fluid rounded" alt="Imagem">

          <!--Texto explicativo abaixo da imagem-->
          <figcaption class="figure-caption text-center">
            Programando em PHP
          </figcaption>

          <!--Descrição curta sobre o conteúdo-->
          <figcaption class="figure-caption text-center">
            Neste post você vai aprender tudo que você precisa ser para ser um bom programador de PHP!
          </figcaption>
      </figure>
    </div>

    <!-- BOTÕES DE CATEGORIAS -->
    <div>
        <!--Botão para acessar conteúdo sobre Programação-->
        <button type="button" class="btn btn-primary">Programação</button>

        <!--Botão para acessar conteúdo sobre PHP-->
        <button type="button" class="btn btn-success">PHP</button>

        <!--Botão para acessar conteúdo sobre Lógica de Programação-->
        <button type="button" class="btn btn-danger">Lógica de Programação</button>
    </div><br>

   
      <!--Percorre as informações dos cards para exibir na tela inicial-->

      <div class="container mt-4">
        <!--Define um container padrão do Bootstrap-->
        <div class="row">

          <!--Início do loop que mostra cada post-->
          <?php foreach($posts as $id => $post): ?>

          <!--Cada card será exibido em uma coluna-->
          <div class="col-md-4 d-flex align-items-stretch mb-4"> 
            <!--Estrutura do card-->
            <div class="card h-100 shadow-sm">

              <!--Imagem do post-->
              <img class="card-img-top" src="<?= $post['img'] ?>" alt="<?= $post['title'] ?>">
          
              <!--Corpo do card (título e descrição)-->
              <div class="card-body d-flex flex-column">
                <!--Título do post-->
                <h5 class="card-title"><?= $post['title']; ?></h5>
                <!--Descrição curta do post-->
                <p class="card-text flex-grow-1"><?= $post['description']; ?></p>
            
                <!--Tags do post-->
                <div class="mb-3">
                  <a href="#" class="badge badge-primary">Programação</a>
                  <a href="#" class="badge badge-primary">HTML</a>
                  <a href="#" class="badge badge-primary">PHP</a>
                </div>
            
                <!--Botão para ler o post completo-->
                <a href="post.php?id=<?= $id ?>" class="btn btn-primary mt-auto">Ler mais</a>
              </div>
            </div>
          </div>

          <!--Fim do card individual e do loop dos posts-->
          <?php endforeach; ?>
        </div>
      </div>

</main>
</html>

<?php 
// Inclui o rodapé da página (footer)
include_once "templates/footer.php" 
?> 

