<?php foreach($posts as $id => $post): ?>
    <div class="row"> 
      <div class= "card" style="width: 18rem;">
        <div class= "col-md-10 mb-4">
          <div class= "card">
            <img class = "card-img-top" src = "<?= $post['img'] ?>">  
            <div class = "card-body">
              <h5 class = "card-title"> <?= $post['title']; ?> </h5>
              <p class="card-text"> <?= $post['description']; ?> </p>
              <a href="#" class="badge badge-primary">Programação</a>
              <a href="post.php?id=<?php echo $id; ?>" class ="btn btn-primary">Ler mais</a>
            </div>
          </div>
        </div>
    </div>


<footer class="rodape bg-black" >
    <p class= "p-rodape text-black">TECHCODE © 2025</p>
</footer>
 

<a href="#" class="badge badge-primary">Programação</a>
    <a href="#" class="badge badge-primary">HTML</a>
    <a href="#" class="badge badge-primary">PHP</a>
    <br>
    <br>



    <?php foreach($posts as $id => $post): ?>

    <div class="row"> 
      <div class= "cards" style="width: 20rem;">
        <div class= "col-md-15 d-flex">
          <div class= "card h-100">
            <img class = "card-img-top" src = "<?= $post['img'] ?>">  
            <div class = "card-body">
              <h5 class = "card-title"> <?= $post['title']; ?> </h5>
              <p class="card-text"> <?= $post['description']; ?> </p>
              <a href="#" class="badge badge-primary">Programação</a>
              <a href="#" class="badge badge-primary">HTML</a>
              <a href="#" class="badge badge-primary">PHP</a>
             <br>
             <br>
              <a href="post.php?id=<?php echo $id; ?>" class ="btn btn-primary">Ler mais</a>
            </div>
          </div>
        </div>
    </div>
<?php endforeach; ?>
  </div>













   