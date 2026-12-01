<?php
    require "../../autoload.php";

    $dao = new SalaHasAssentoDAO();

    $dao->destroy($_GET['sala_id_sala'], $_GET['assento_idassento']);

    header('Location: index.php');