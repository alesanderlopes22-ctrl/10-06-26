<?php
$pessoas = [

    [
        'id' => '1',
        'nome'=> 'luan',
        'idade'=> '18',
        'trabalho'=> 'desempregado',
        'salario'=> '200'
    ],
    [
        'id' => '2',
        'nome'=> 'alex',
        'idade'=> '17',
        'trabalho'=> 'assistente da PRF',
        'salario'=> '4000'
    ],
    [
        'id' => '3',
        'nome'=> 'miguel',
        'idade'=> '18',
        'trabalho'=> 'servente de pedreiro',
        'salario'=> '100'
    ],
    [
        'id' => '4',
        'nome'=> 'alexandre',
        'idade'=> '17',
        'trabalho'=> 'pedreiro',
        'salario'=> '200'
    ],
    [
        'id' => '5',
        'nome'=> 'nicolas',
        'idade'=> '18',
        'trabalho'=> 'açougueiro',
        'salario'=> '799'
    ],
    [
        'id' => '6',
        'nome'=> 'paje',
        'idade'=> '18',
        'trabalho'=> 'mecanico',
        'salario'=> '900'
    ],
    [
        'id' => '7',
        'nome'=> 'nathan',
        'idade'=> '17',
        'trabalho'=> 'atendente',
        'salario'=> '1,0'
    ],
    [
        'id' => '8',
        'nome'=> 'davi',
        'idade'=> '17',
        'trabalho'=> 'framework',
        'salario'=> '100'
    ],
    [
        'id' => '9',
        'nome'=> 'kaua',
        'idade'=> '23',
        'trabalho'=> 'professor',
        'salario'=> '300'
    ],

];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <table>
    
        <tr>
        
            <th>id</th>
            <th>nome</th>
            <th>idade</th>
            <th>trabalho</th>
            <th>salario</th>
        </tr>
        <?php foreach($pessoas 
        as $pessoa):?>
        <tr>
            <td><?php echo $pessoa ['id'] ?></td>
            <td><? echo $pessoa ['nome']?></td>
            <td><?php echo $pessoa ['idade']?></td>
            <td><? echo $pessoa ['trabalho']?></td>
            <td><?echo $pessoa ['salario'] ?></td>
        </tr>
        <?php endforeach?>
       
                
    </table>
</body>
</html>

