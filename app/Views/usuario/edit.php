<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>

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
            max-width:900px;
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
            margin-bottom:18px;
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
            font-size:16px;
        }

        .grid-2{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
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

        <h2>Editar Usuário #<?=$Usuario['cpf']?></h2>

        <?=form_open('UsuarioController/salvar')?>

            <div class="form-group">
                <label>CPF</label>
                <input type="number" name="cpf" value="<?=$Usuario['cpf']?>" required>
            </div>

            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" value="<?=$Usuario['nome']?>" required>
            </div>

            <div class="grid-2">

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?=$Usuario['email']?>" required>
                </div>

                <div class="form-group">
                    <label>Telefone</label>
                    <input type="number" name="telefone" value="<?=$Usuario['telefone']?>">
                </div>

            </div>

            <div class="form-group">
                <label>Endereço</label>
                <input type="text" name="endereco" value="<?=$Usuario['endereco']?>">
            </div>

            <div class="grid-2">

                <div class="form-group">
                    <label>Número</label>
                    <input type="number" name="numero" value="<?=$Usuario['numero']?>">
                </div>

                <div class="form-group">
                    <label>Bairro</label>
                    <input type="text" name="bairro" value="<?=$Usuario['bairro']?>">
                </div>

            </div>

            <div class="grid-2">

                <div class="form-group">
                    <label>Cidade</label>
                    <input type="text" name="cidade" value="<?=$Usuario['cidade']?>">
                </div>

                <div class="form-group">
                    <label>UF</label>

                    <select name="uf">

                        <option value="<?=$Usuario['uf']?>" selected disabled>
                            <?=$Usuario['uf']?>
                        </option>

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

            </div>

            <div class="form-group">
                <label>Data de Nascimento</label>
                <input type="date" name="data_nascimento" value="<?=$Usuario['data_nascimento']?>">
            </div>

            <div class="form-group">
                <label>Tipo de Usuário</label>

                <select name="id_tipo_usuario">

                    <?php foreach($TipoUsuario as $t) : ?>
                        <option value="<?=$t['id']?>"
                            <?=($t['id'] == $Usuario['id_tipo_usuario']) ? 'selected' : ''?>>
                            <?=$t['nome']?>
                        </option>
                    <?php endforeach ?>

                </select>

            </div>

            <div class="buttons">

                <button type="submit">
                    Atualizar
                </button>

                <?=anchor(
                    'UsuarioController/index',
                    'Voltar',
                    ['class'=>'btn-voltar']
                )?>

            </div>

        <?=form_close()?>

    </div>

</div>

</body>
</html>