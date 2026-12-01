<?php
    require "../../autoload.php";

    // Instanciar um objeto da classe SalaHasAssento (bean)
    $sala_has_assento = new SalaHasAssento();

    // Definir os valores dos atributos a partir dos dados do form
    $sala = new Sala();
    $sala->setId($_POST['sala_id_sala']);

    $assento = new Assento();
    $assento->setId($_POST['assento_idassento']);

    $sala_has_assento->setSala_id_sala($sala);
    $sala_has_assento->setAssento_idassento($assento);

    // Instanciar um objeto da classe SalaHasAssentoDAO
    $dao = new SalaHasAssentoDAO();

    // Excluir a associação antiga
    $dao->destroy($_POST['sala_id_antiga'], $_POST['assento_idantigo']);

    // Cadastrar a nova associação
    $dao->create($sala_has_assento);

    // Redirecionar para o index
    header('Location: index.php');