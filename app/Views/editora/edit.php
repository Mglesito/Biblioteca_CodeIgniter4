<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Editora</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f2f4f8;
            min-height:100vh;
        }

        header{
            background:#0f172a;
            color:white;
            text-align:center;
            padding:25px;
            box-shadow:0 2px 8px rgba(0,0,0,.2);
        }

        .container{
            max-width:800px;
            margin:40px auto;
            padding:20px;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 4px 10px rgba(0,0,0,.1);
        }

        .card h2{
            color:#0f172a;
            margin-bottom:25px;
        }

        .form-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#334155;
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #cbd5e1;
            border-radius:8px;
            font-size:16px;
        }

        .buttons{
            display:flex;
            gap:10px;
            margin-top:25px;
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

        .btn-voltar{
            text-decoration:none;
            background:#64748b;
            color:white;
            padding:12px 20px;
            border-radius:8px;
            transition:.3s;
        }

        .btn-voltar:hover{
            background:#475569;
        }
    </style>
</head>
<body>

<header>
    <h1>Sistema de Biblioteca</h1>
</header>

<div class="container">

    <div class="card">

        <h2>Editar Editora #<?= $editora['id'] ?></h2>

        <?= form_open('EditoraController/salvar') ?>

            <input
                type="hidden"
                name="id"
                value="<?= $editora['id'] ?>"
            >

            <div class="form-group">
                <label>Nome</label>
                <input
                    type="text"
                    name="nome"
                    value="<?= $editora['nome'] ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>E-mail</label>
                <input
                    type="email"
                    name="email"
                    value="<?= $editora['email'] ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Telefone</label>
                <input
                    type="text"
                    name="telefone"
                    value="<?= $editora['telefone'] ?>"
                >
            </div>

            <div class="buttons">

                <button type="submit">
                    Salvar Alterações
                </button>

                <?= anchor(
                    'EditoraController/index',
                    'Voltar',
                    ['class' => 'btn-voltar']
                ) ?>

            </div>

        <?= form_close() ?>

    </div>

</div>

</body>
</html>