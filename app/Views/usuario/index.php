<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>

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
            max-width:1400px;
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

        .grid-2{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
        }

        .grid-3{
            display:grid;
            grid-template-columns:1fr 1fr 1fr;
            gap:15px;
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
            font-size:14px;
        }

        thead{
            background:#0f172a;
            color:white;
        }

        th, td{
            padding:12px;
            border-bottom:1px solid #e2e8f0;
            text-align:left;
            vertical-align:top;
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

        <h3>Novo Usuário</h3>

        <?=form_open('UsuarioController/salvar')?>

        <div class="grid-2">

            <div class="form-group">
                <label>CPF</label>
                <input type="number" name="cpf" required>
            </div>

            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" required>
            </div>

        </div>

        <div class="grid-2">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div class="form-group">
                <label>Telefone</label>
                <input type="number" name="telefone">
            </div>

        </div>

        <div class="form-group">
            <label>Endereço</label>
            <input type="text" name="endereco">
        </div>

        <div class="grid-3">

            <div class="form-group">
                <label>Número</label>
                <input type="number" name="numero">
            </div>

            <div class="form-group">
                <label>Bairro</label>
                <input type="text" name="bairro">
            </div>

            <div class="form-group">
                <label>Cidade</label>
                <input type="text" name="cidade">
            </div>

        </div>

        <div class="grid-2">

            <div class="form-group">
                <label>UF</label>

                <select name="uf">
                    <option value="" selected disabled>Selecione...</option>
                    <option value="Acre">Acre</option>
                    <option value="Alagoas">Alagoas</option>
                    <option value="Amapá">Amapá</option>
                    <option value="Amazonas">Amazonas</option>
                    <option value="Bahia">Bahia</option>
                    <option value="Ceará">Ceará</option>
                    <option value="Distrito Federal">Distrito Federal</option>
                    <option value="Espírito Santo">Espírito Santo</option>
                    <option value="Goiás">Goiás</option>
                    <option value="Maranhão">Maranhão</option>
                    <option value="Mato Grosso">Mato Grosso</option>
                    <option value="Mato Grosso do Sul">Mato Grosso do Sul</option>
                    <option value="Minas Gerais">Minas Gerais</option>
                    <option value="Pará">Pará</option>
                    <option value="Paraíba">Paraíba</option>
                    <option value="Paraná">Paraná</option>
                    <option value="Pernambuco">Pernambuco</option>
                    <option value="Piauí">Piauí</option>
                    <option value="Rio de Janeiro">Rio de Janeiro</option>
                    <option value="Rio Grande do Norte">Rio Grande do Norte</option>
                    <option value="Rio Grande do Sul">Rio Grande do Sul</option>
                    <option value="Rondônia">Rondônia</option>
                    <option value="Roraima">Roraima</option>
                    <option value="Santa Catarina">Santa Catarina</option>
                    <option value="São Paulo">São Paulo</option>
                    <option value="Sergipe">Sergipe</option>
                    <option value="Tocantins">Tocantins</option>
                </select>

            </div>

            <div class="form-group">
                <label>Data de Nascimento</label>
                <input type="date" name="data_nascimento">
            </div>

        </div>

        <div class="form-group">
            <label>Tipo de Usuário</label>

            <select name="id_tipo_usuario">
                <option value="" selected disabled>Selecione...</option>

                <?php foreach($TipoUsuario as $t) : ?>
                    <option value="<?=$t['id']?>">
                        <?=$t['nome']?>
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

        <h3>Usuários Cadastrados</h3>

        <table>

            <thead>
                <tr>
                    <th>CPF</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Endereço</th>
                    <th>Nº</th>
                    <th>Bairro</th>
                    <th>Cidade</th>
                    <th>UF</th>
                    <th>Nascimento</th>
                    <th>Tipo</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($Usuario as $u) : ?>
                    <tr>

                        <td>
                            <?=anchor(
                                'UsuarioController/editar/'.$u['cpf'],
                                $u['cpf']
                            )?>
                        </td>

                        <td><?=$u['nome']?></td>
                        <td><?=$u['email']?></td>
                        <td><?=$u['telefone']?></td>
                        <td><?=$u['endereco']?></td>
                        <td><?=$u['numero']?></td>
                        <td><?=$u['bairro']?></td>
                        <td><?=$u['cidade']?></td>
                        <td><?=$u['uf']?></td>
                        <td><?=date('d/m/Y', strtotime($u['data_nascimento']))?></td>

                        <td>
                            <?php foreach($TipoUsuario as $tipo) : ?>
                                <?php if($tipo['id'] == $u['id_tipo_usuario']) : ?>
                                    <?=$tipo['nome']?>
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