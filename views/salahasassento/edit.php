<?php 
    require "../../autoload.php";

    $dao = new SalaHasAssentoDAO();
    $sala_has_assento = $dao->find($_GET['sala_id_sala'], $_GET['assento_idassento']);

    $daoSala = new SalaDAO();
    $daoAssento = new AssentoDAO();
?>

<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors" />
    <meta name="generator" content="Astro v5.13.2" />
    <title>Editar Sala e Assento</title>
    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/dashboard/" />
    <script src="../../js/color-modes.js"></script>
    <link href="../../css/bootstrap.min.css" rel="stylesheet" />
    <meta name="theme-color" content="#712cf9" />
    <link href="../../css/dashboard.css" rel="stylesheet" />
     <link href="../../css/style.css" rel="stylesheet" />

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }

      .b-example-divider {
        width: 100%;
        height: 3rem;
        background-color: #0000001a;
        border: solid rgba(0, 0, 0, 0.15);
        border-width: 1px 0;
        box-shadow:
          inset 0 0.5em 1.5em #0000001a,
          inset 0 0.125em 0.5em #00000026;
      }

      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }

      .bi {
        vertical-align: -0.125em;
        fill: currentColor;
      }

      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }

      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }

      .btn-bd-primary {
        --bs-btn-font-weight: 600;
        --bs-btn-color: var(--bs-white);
        --bs-btn-bg: #712cf9;
        --bs-btn-border-color: #712cf9;
        --bs-btn-hover-color: var(--bs-white);
        --bs-btn-hover-bg: #6528e0;
        --bs-btn-hover-border-color: #6528e0;
      }

      .bd-mode-toggle {
        z-index: 1500;
      }

      .bd-mode-toggle .bi {
        width: 1em;
        height: 1em;
      }

      .bd-mode-toggle .dropdown-menu .active .bi {
        display: block !important;
      }
    </style>
  </head>

  <body>

    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      <symbol id="check2" viewBox="0 0 16 16">
        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"></path>
      </symbol>
      <symbol id="circle-half" viewBox="0 0 16 16">
        <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"></path>
      </symbol>
      <symbol id="moon-stars-fill" viewBox="0 0 16 16">
        <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"></path>
      </symbol>
      <symbol id="sun-fill" viewBox="0 0 16 16">
        <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"></path>
      </symbol>
    </svg>

    <div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
      <button class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center"
        id="bd-theme" type="button" aria-expanded="false"
        data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
        <svg class="bi my-1 theme-icon-active" aria-hidden="true">
          <use href="#circle-half"></use>
        </svg>
        <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
      </button>

      <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center"
            data-bs-theme-value="light" aria-pressed="false">
            Light
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center"
            data-bs-theme-value="dark" aria-pressed="false">
            Dark
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center active"
            data-bs-theme-value="auto" aria-pressed="true">
            Auto
          </button>
        </li>
      </ul>
    </div>

    <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark">
      <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">
        CineCat
      </a>
    </header>

    <div class="container-fluid">
      <div class="row">

        <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
          <div class="offcanvas-md offcanvas-end bg-body-tertiary"
            tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">

            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="sidebarMenuLabel">CineCat</h5>
              <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                data-bs-target="#sidebarMenu" aria-label="Close"></button>
            </div>

            <?php include "../menu/navbar.php" ?>

          </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

          <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Editar Sala e Assento</h1>
          </div>

          <div class="table-responsive small">

            <form action="update.php" method="post">

              <div class="form-group">
                <label for="sala_id_sala">Sala</label>

                <select name="sala_id_sala" class="form-control">
                  <?php foreach($daoSala->read() as $sala) : ?>

                    <?php if($sala->getId() == $sala_has_assento->getSala_id_sala()->getId()) : ?>
                      <option selected value="<?= $sala->getId() ?>">
                        <?= $sala->getNome() ?>
                      </option>
                    <?php else : ?>
                      <option value="<?= $sala->getId() ?>">
                        <?= $sala->getNome() ?>
                      </option>
                    <?php endif ?>

                  <?php endforeach ?>
                </select>
              </div>

              <div class="form-group">
                <label for="assento_idassento">Assento</label>

                <select name="assento_idassento" class="form-control">
                  <?php foreach($daoAssento->read() as $assento) : ?>

                    <?php if($assento->getId() == $sala_has_assento->getAssento_idassento()->getId()) : ?>
                      <option selected value="<?= $assento->getId() ?>">
                        <?= $assento->getNumero() ?> - Fila <?= $assento->getFila() ?>
                      </option>
                    <?php else : ?>
                      <option value="<?= $assento->getId() ?>">
                        <?= $assento->getNumero() ?> - Fila <?= $assento->getFila() ?>
                      </option>
                    <?php endif ?>

                  <?php endforeach ?>
                </select>
              </div>

              <input type="hidden" name="sala_id_antiga"
                value="<?= $sala_has_assento->getSala_id_sala()->getId() ?>">

              <input type="hidden" name="assento_idantigo"
                value="<?= $sala_has_assento->getAssento_idassento()->getId() ?>">

              <div class="form-group">
                <input type="reset" value="Limpar" class="btn">
                <input type="submit" value="Salvar" class="btn btn-success">
              </div>

            </form>

          </div>
        </main>
      </div>
    </div>

    <script src="../../js/bootstrap.bundle.min.js"></script>
    <script src="../../js/dashboard.js"></script>

  </body>
</html>