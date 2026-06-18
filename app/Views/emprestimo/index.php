<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empréstimos</title>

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
            max-width:1200px;
            margin:40px auto;
            padding:20px;
        }

        .btn-home{
            display:inline-block;
            text-decoration:none;
            background:#64748b;
            color:white;
            padding:10px 20px;
            border-radius:8px;
            margin-bottom:20px;
            transition:.3s;
        }

        .btn-home:hover{
            background:#475569;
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
            margin-bottom:20px;
        }

        .form-group{
            margin-bottom:15px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#334155;
        }

        input,
        select{
            width:100%;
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

        thead{
            background:#0f172a;
            color:white;
        }

        th, td{
            padding:12px;
            text-align:left;
            border-bottom:1px solid #e2e8f0;
        }

        tbody tr:hover{
            background:#f8fafc;
        }

        td a{
            color:#1e3a8a;
            font-weight:bold;
            text-decoration:none;
        }

        td a:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

<header>
    <h1>Sistema de Biblioteca</h1>
</header>

<div class="container">

    <?=anchor(
        'HomeController/index',
        'Home',
        ['class'=>'btn-home']
    )?>

    <div class="card">

        <h3>Novo Empréstimo</h3>

        <?=form_open('EmprestimoController/salvar')?>

            <div class="form-group">
                <label>Data de Início</label>
                <input
                    type="date"
                    name="data_inicio"
                    required
                >
            </div>

            <div class="form-group">
                <label>Data de Devolução</label>
                <input
                    type="date"
                    name="data_fim"
                    required
                >
            </div>

            <div class="form-group">
                <label>Usuário</label>

                <select name="id_usuario" required>
                    <option value="" selected disabled>
                        Selecione...
                    </option>

                    <?php foreach($Usuario as $u) : ?>
                        <option value="<?=$u['cpf']?>">
                            <?=$u['nome']?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="form-group">
                <label>Livro</label>

                <select name="id_livro" required>
                    <option value="" selected disabled>
                        Selecione...
                    </option>

                    <?php foreach($Livro as $l) : ?>
                        <option value="<?=$l['id']?>">
                            <?=$l['isbn']?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <button type="submit">
                Cadastrar
            </button>

        <?=form_close()?>

    </div>

    <div class="card">

        <h3>Empréstimos Cadastrados</h3>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data de Início</th>
                    <th>Data de Devolução</th>
                    <th>Livro</th>
                    <th>Usuário</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($Emprestimo as $e) : ?>

                    <tr>

                        <td>
                            <?=anchor(
                                'EmprestimoController/editar/'.$e['id'],
                                $e['id']
                            )?>
                        </td>

                        <td><?=$e['data_inicio']?></td>

                        <td><?=$e['data_fim']?></td>

                        <td>
                            <?php foreach($Livro as $l) : ?>
                                <?php if($e['id_livro'] == $l['id']) : ?>
                                    <?=$l['isbn']?>
                                <?php endif ?>
                            <?php endforeach ?>
                        </td>

                        <td>
                            <?php foreach($Usuario as $u) : ?>
                                <?php if($e['id_usuario'] == $u['cpf']) : ?>
                                    <?=$u['nome']?>
                                <?php endif ?>
                            <?php endforeach ?>
                        </td>

                    </tr>

                <?php endforeach ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>