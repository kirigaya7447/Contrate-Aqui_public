<html>

<body>

    <?php
    switch ($localWeb) {
        case "Posts":
    ?>
            <nav id="nav" class="navbar navbar-expand-lg navbar-expand-md navbar-light bg-dark">
                <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                    <ul>
                        <li>
                            <div class="divsNav">
                                <img id="logo" src="Style/Images/logoCA.png">
                            </div>
                        </li>
                        <li>
                            <div class="divsNav">
                                <h4>Contrate Aqui</h4>
                            </div>
                        </li>
                        <?php
                        if ($tipo === "Visitante") {
                            print 
                                "<li>
                                    <div class=\"divsNav\">
                                        <a class=\"btnsVisitante\" href=\"Cadastro/\">
                                            <button type=\"button\" class=\"btn btn-outline-primary\">Cadastrar no CA</button>
                                        </a>
                                        <a class=\"btnsVisitante\" href=\"Login/\">
                                            <button type=\"button\" class=\"btn btn-outline-primary\">Login</button>
                                        </a>
                                        <a class=\"btnsVisitante\" href=\"Vagas/\">
                                            <button type=\"button\" class=\"btn btn-outline-primary\">Ver vagas</button>
                                        </a>
                                    </div>
                                </li>";
                        } else if (isset($_SESSION["email"])) {

                            print "<li>
                            <div class=\"divsNav\">
                            <div class=\"dropdownInte\">";
                            if ($foto == "") {
                                print "<li><img id=\"imgPerfilNav\" src=\"Style/Images/Sem-foto.jpeg\">
                                    <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                            } else {
                                print "<li><img id=\"imgPerfilNav\" src=\"../DadosUsers/ImagensPerfil/$foto\">
                                    <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                            }

                            print "<div id=\"dropdown\" class=\"dropOptions\">
                                <a href=\"Posts/Postar/\">Fazer postagem</a>
                                <a href=\"Perfil/\">Perfil</a>
                                <a href=\"Pesquisa/\">Pesquisar</a>
                                <a href=\"#\">Postagem temporária</a>
                                <a href=\"Vagas/\">Vagas</a>";


                            if ($tipo === "Empresa") {
                                print "<a href=\"Vagas/Anunciar/\">Anunciar vaga</a>";
                            }

                            print "<a href=\"Conexao/fecha.php\">Logout</a>
                                            </div>
                                        </li>
                                    </div>
                                    </div>
                                    </div>
                                </li>";
                        }
                        ?>
                    </ul>
                </div>
            </nav>
    <?php
            break;

        case "Login":
                ?>
                
                <nav id="nav" class="navbar navbar-expand-lg navbar-expand-md navbar-light bg-dark">
        <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
            <ul>
                <li>
                    <div class="divsNav">
                        <img id="logo" src="../Style/Images/logoCA.png">
                    </div>
                </li>
                <li>
                    <div class="divsNav">
                        <h4>Contrate Aqui</h4>
                    </div>
                </li>
                <?php
                if ($tipo === "Visitante") {
          print
                                "<li>
                                    <div>
                                        <a class=\"btnsVisitante\" href=\"../Cadastro/\">
                                            <button type=\"button\" class=\"btn btn-outline-primary\">Cadastrar no CA</button>
                                        </a>
                                        <a class=\"btnsVisitante\" href=\"../\">
                                            <button type=\"button\" class=\"btn btn-outline-primary\">Posts</button>
                                        </a>
                                        <a class=\"btnsVisitante\" href=\"../Vagas/\">
                                            <button type=\"button\" class=\"btn btn-outline-primary\">Ver vagas</button>
                                        </a>
                                    </div>
                                </li>";
                } else if (isset($_SESSION["email"])) {

                    print "<li>
                            <div class=\"divsNav\">
                            <div class=\"dropdownInte\">";
                    if ($foto == "") {
                        print "<li><img id=\"imgPerfilNav\" src=\"../Style/Images/Sem-foto.jpeg\">
                                    <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    } else {
                        print "<li><img id=\"imgPerfilNav\" src=\"../DadosUsers/ImagensPerfil/$foto\">
                                    <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    }

                    print "<div id=\"dropdown\" class=\"dropOptions\">
                                <a href=\"../Posts/Postar/\">Fazer postagem</a>
                                <a href=\"../Perfil/\">Perfil</a>
                                <a href=\"../Pesquisa/\">Pesquisar</a>
                                <a href=\"#\">Postagem temporária</a>
                                <a href=\"../Vagas/\">Vagas</a>";


                    if ($tipo === "Empresa") {
                        print "<a href=\"../Vagas/Anunciar/\">Anunciar vaga</a>";
                    }

                    print "<a href=\"../Conexao/fecha.php\">Logout</a>
                                            </div>
                                        </li>
                                    </div>
                                    </div>
                                    </div>
                                </li>";
                }
                ?>
            </ul>
        </div>
    </nav>
                <?php

            break;
    }
    ?>
</body>

</html>