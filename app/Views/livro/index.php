<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livros</title>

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

        <h3>Novo Livro</h3>

        <?=form_open('LivroController/salvar')?>

            <div class="form-group">
                <label>ISBN</label>
                <input type="number" name="isbn" required>
            </div>

            <div class="form-group">
                <label>Quantidade de Páginas</label>
                <input type="number" name="paginas" required>
            </div>

            <div class="form-group">
                <label>Ano</label>
                <input type="number" name="ano" required>
            </div>

            <div class="form-group">
                <label>Obra</label>
                <select name="id_obra" required>
                    <option value="" selected disabled>Selecione...</option>

                    <?php foreach($Obra as $o) : ?>
                        <option value="<?=$o['id']?>">
                            <?=$o['titulo']?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="form-group">
                <label>Editora</label>
                <select name="id_editora" required>
                    <option value="" selected disabled>Selecione...</option>

                    <?php foreach($Editora as $e) : ?>
                        <option value="<?=$e['id']?>">
                            <?=$e['nome']?>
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

        <h3>Livros Cadastrados</h3>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>ISBN</th>
                    <th>Páginas</th>
                    <th>Ano</th>
                    <th>Obra</th>
                    <th>Editora</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($Livro as $l) : ?>
                    <tr>

                        <td><?=$l['id']?></td>

                        <td>
                            <?=anchor(
                                'LivroController/editar/'.$l['id'],
                                $l['isbn']
                            )?>
                        </td>

                        <td><?=$l['paginas']?></td>

                        <td><?=$l['ano']?></td>

                        <td>
                            <?php foreach($Obra as $o) : ?>
                                <?php if($l['id_obra'] == $o['id']) : ?>
                                    <?=$o['titulo']?>
                                <?php endif ?>
                            <?php endforeach ?>
                        </td>

                        <td>
                            <?php foreach($Editora as $e) : ?>
                                <?php if($l['id_editora'] == $e['id']) : ?>
                                    <?=$e['nome']?>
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