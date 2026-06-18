<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autores</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background:#f2f4f8;
            min-height:100vh;
        }

        header{
            background:#0f172a;
            color:white;
            padding:25px;
            text-align:center;
            box-shadow:0 2px 8px rgba(0,0,0,.2);
        }

        .container{
            max-width:1000px;
            margin:30px auto;
            padding:20px;
        }

        .btn{
            display:inline-block;
            text-decoration:none;
            background:#1e3a8a;
            color:white;
            padding:10px 20px;
            border-radius:8px;
            margin-bottom:20px;
            transition:.3s;
        }

        .btn:hover{
            background:#0f172a;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 4px 10px rgba(0,0,0,.1);
            margin-bottom:25px;
        }

        .card h3{
            color:#0f172a;
            margin-bottom:15px;
        }

        form{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        input[type=text]{
            flex:1;
            min-width:250px;
            padding:12px;
            border:1px solid #cbd5e1;
            border-radius:8px;
        }

        button{
            background:#1e3a8a;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:8px;
            cursor:pointer;
            transition:.3s;
        }

        button:hover{
            background:#0f172a;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#0f172a;
            color:white;
            padding:12px;
            text-align:left;
        }

        td{
            padding:12px;
            border-bottom:1px solid #e2e8f0;
        }

        tr:hover{
            background:#f8fafc;
        }

        td a{
            color:#1e3a8a;
            text-decoration:none;
            font-weight:bold;
        }

        td a:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

<header>
    <h1>Cadastro de Autores</h1>
</header>

<div class="container">

    <?= anchor(
        'HomeController/index',
        'Voltar para Home',
        ['class' => 'btn']
    ) ?>

    <div class="card">
        <h3>Novo Autor</h3>

        <?= form_open('AutorController/salvar/') ?>

            <input
                type="text"
                name="nome"
                placeholder="Digite o nome do autor"
                required
            >

            <button type="submit">
                Cadastrar
            </button>

        <?= form_close() ?>
    </div>

    <div class="card">
        <h3>Autores Cadastrados</h3>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($autores as $a) : ?>
                    <tr>
                        <td><?= $a['id'] ?></td>
                        <td>
                            <?= anchor(
                                'AutorController/editar/'.$a['id'],
                                $a['nome']
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>

        </table>
    </div>

</div>

</body>
</html>