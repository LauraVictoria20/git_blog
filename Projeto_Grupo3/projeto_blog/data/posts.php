<?php
// Criação do array $posts que armazena todo o conteúdo dos cards do nosso blog
// Cada post possui: id, título, descrição, imagem, conteúdo e tags

$posts = [

   [
    "id" => 1,
    "title" => "Introdução ao HTML",
    "description" => "Aprenda a tecnologia fundamental para a criação e estruturação de páginas da web,
    definindo a organização de conteúdos como textos, imagens e links por meio de etiquetas (tags).",
    "tags" => ["Programação", "HTML", "Lógica de programação"],
    "img" => "img/foto-10.jpeg",
    "conteudo" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolore labore quis omnis accusantium totam, 
      mollitia quia suscipit necessitatibus ut aliquam in tenetur odit, praesentium illo voluptas minima, possimus facilis hic?"
   ],

   [
    "id" => 2              ,
    "title" => "Programaçao em PHP",
    "description" => "Uma linguagem de script de propósito geral, de código aberto, utilizada
    principalmente para o desenvolvimento web no lado do servidor (backend)",
    "tags" => ["Programação", "HTML", "Lógica de programação"],
    "img" => "img/img_6.jpg",
    "conteudo" => "PHP é uma linguagem de script usada no back-end. Linguagens de script automatizam tarefas, 
    como validar formulários. Por exemplo, um script pode verificar se todos os campos de um
     formulário foram preenchidos antes do envio. "
   ],

   [
    "id" => 3,
    "title" => "Introdução ao CSS",
    "description" => "Aprenda a linguagem de folha de estilo usada para apresentar documentos escritos em HTML ou XML, 
    permitindo controlar a aparência, 
    o layout e o design de páginas web, como cores, fontes, tamanhos e a disposição de elementos na tela, papel ou em outros meios.",
    "tags" => ["Programação", "HTML", "Lógica de programação"],
    "img" => "img/img_6.jpg",
    "conteudo" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolore labore quis omnis accusantium totam, 
      mollitia quia suscipit necessitatibus ut aliquam in tenetur odit, praesentium illo voluptas minima"
   ],

];

?>