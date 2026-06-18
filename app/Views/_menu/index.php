<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Biblioteca</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background-color:#f2f4f8;
            min-height:100vh;
        }

        header{
            background:#0f172a;
            color:white;
            text-align:center;
            padding:30px;
            box-shadow:0 2px 8px rgba(0,0,0,0.2);
        }

        header h1{
            margin-bottom:10px;
        }

        header p{
            color:#cbd5e1;
        }

        .container{
            max-width:1000px;
            margin:40px auto;
            padding:20px;
        }

        .menu{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
            gap:20px;
            list-style:none;
        }

        .menu li a{
            display:flex;
            justify-content:center;
            align-items:center;
            text-decoration:none;
            background:white;
            color:#0f172a;
            height:120px;
            border-radius:12px;
            font-size:1.2rem;
            font-weight:bold;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            transition:0.3s;
            border-left:6px solid #1e3a8a;
        }

        .menu li a:hover{
            transform:translateY(-5px);
            background:#1e3a8a;
            color:white;
        }

        footer{
            text-align:center;
            padding:20px;
            margin-top:40px;
            color:#64748b;
        }
    </style>
</head>
<body>

<header>
    <h1>Sistema de Biblioteca</h1>
    <p>Gerenciamento de livros, autores, editoras e empréstimos</p>
</header>

<div class="container">

    <ul class="menu">
        <?php foreach($lista as $item) : ?>
            <li>
                <?= anchor(
                    $item . 'Controller/index',
                    ucfirst($item)
                ) ?>
            </li>
        <?php endforeach ?>
    </ul>

</div>

<footer>
    Sistema de Biblioteca - CodeIgniter 4
</footer>

</body>
</html>