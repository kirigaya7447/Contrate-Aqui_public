//Faz o menu de quando o usuário está logado funcionar
window.onclick = function (event) {
    if (!event.target.matches("#btnDrop")) {
        let dropdowns = document.getElementsByClassName("dropOptions");
        for (let cont = 0; cont < dropdowns.length; cont++) {
            let openDrop = dropdowns[cont];
            if (openDrop.classList.contains("show")) {
                openDrop.classList.remove("show");
            }
        }
    }
}

//Apresenta os dados no menu do usuário logado para a navegação
function caminhar() {
    document.getElementById("dropdown").classList.toggle("show");
}

//Usado no cadastro e no index
function verSenha(sen) {
    switch (sen) {
        case 1:
            if (document.getElementById("btnSenha").innerHTML == "Visualizar") {
                document.getElementById("btnSenha").innerHTML = "Esconder";
                document.getElementById("senha").type = "text";
            }
            else {
                document.getElementById("btnSenha").innerHTML = "Visualizar";
                document.getElementById("senha").type = "password";
            }
            break;
        case 2:
            if (document.getElementById("btnSenha2").innerHTML == "Visualizar") {
                document.getElementById("btnSenha2").innerHTML = "Esconder";
                document.getElementById("senha2").type = "text";
            }
            else {
                document.getElementById("btnSenha2").innerHTML = "Visualizar";
                document.getElementById("senha2").type = "password";
            }
            break;
    }
}

//Usado no cadastro
function validarSen() {
    let sen1 = document.getElementById("senha").value;
    let sen2 = document.getElementById("senha2").value;
    if (sen1 !== sen2) {
        document.getElementById("senErro").innerHTML = "As senhas não são iguais";
        document.getElementById("senErro").style.color = "red";
        document.getElementById("btnCadastrar").type = "button";
    }
    else {
        document.getElementById("senErro").innerHTML = "Correto";
        document.getElementById("senErro").style.color = "rgb(0,230,0)";
        document.getElementById("btnCadastrar").type = "submit";
    }
}

//Usado no cadastro das empresas
function validarCnpj() {
    let cnpj = document.getElementById("cnpj").value;
    //01.234.567/0001-89

    let num1 = cnpj.charAt(0);
    let num2 = cnpj.charAt(1);
    let num3 = cnpj.charAt(3);
    let num4 = cnpj.charAt(4);
    let num5 = cnpj.charAt(5);
    let num6 = cnpj.charAt(7);
    let num7 = cnpj.charAt(8);
    let num8 = cnpj.charAt(9);
    let num9 = cnpj.charAt(11);
    let num10 = cnpj.charAt(12);
    let num11 = cnpj.charAt(13);
    let num12 = cnpj.charAt(14);
    let num13 = cnpj.charAt(16);
    let num14 = cnpj.charAt(17);

    let soma = num12 * 2 + num11 * 3 + num10 * 4 + num9 * 5 + num8 * 6 + num7 * 7 +
        num6 * 8 + num5 * 9 + num4 * 2 + num3 * 3 + num2 * 4 + num1 * 5;

    let rest1 = 11 - (soma % 11);

    if (rest1 >= 10) {
        rest1 = 0;
    }

    soma = num13 * 2 + num12 * 3 + num11 * 4 + num10 * 5 + num9 * 6 + num8 * 7 +
        num7 * 8 + num6 * 9 + num5 * 2 + num4 * 3 + num3 * 4 + num2 * 5 + num1 * 6;

    let rest2 = 11 - (soma % 11);

    if (rest2 >= 10) {
        rest2 = 0;
    }

    if (rest1 == num13 && rest2 == num14) {
        document.getElementById("cnpjErro").innerHTML = "Cnpj correto!";
        document.getElementById("cnpjErro").style.color = "rgb(0,230,0)";
        document.getElementById("btnCadastrar").type = "submit";
    }

    else {
        document.getElementById("cnpjErro").innerHTML = "Cnpj incorreto!";
        document.getElementById("cnpjErro").style.color = "red";
        document.getElementById("btnCadastrar").type = "button";
    }
}

//Quando a caixa Colaborador for selecionada aparece os dados
function revelaCadastro() {
    let tipo = document.getElementById("tipo").value;
    if (tipo === "Colaborador") {
        document.getElementById("escondeCadastro").hidden = false;
    }
    else {
        document.getElementById("escondeCadastro").hidden = true;
    }
}

//Ajax para selecionar cidades
function mostraCidade(uf) {
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function () {
        document.getElementById("cidades").innerHTML = this.responseText;
    }
    xhttp.open("GET", "../Conexao/cidades.php/?idEstado=" + uf);
    xhttp.send();
}

//No perfil para localizar a cidade
function selecionaCidade(nomeCidade) {
    let cidades = document.getElementById("cidades");
    for (let cont = 0; cont < cidades.options.length; cont++) {
        if (cidades.options[cont].text === nomeCidade) {
            cidades.options.selectedIndex = cont;
            break;
        }
    }
}

//Quando o usuário clicar para fazer o próprio currículo
function revelaCurriculo(revela) {
    if (revela === "Não") {
        document.getElementById("fazerCurriculo").hidden = false;
        document.getElementById("subirCurriculo").hidden = true;
    }
    else {
        document.getElementById("fazerCurriculo").hidden = true;
        document.getElementById("subirCurriculo").hidden = false;
    }
}

//Carteira Nacional de Habilitação :)
function revelaCNH(revela) {
    if (revela === "Não") {
        document.getElementById("tipoCNH").hidden = true;
    }
    else {
        document.getElementById("tipoCNH").hidden = false;
    }
}

//Quando a pessoa já trabalhou antes
function revelaTrabalho(revela) {
    if (revela === "Não") {
        document.getElementById("trabalhos").hidden = true;
    }
    else {
        document.getElementById("trabalhos").hidden = false;
    }
}

//Seta o número de trabalhos que a pessoa já realizou
function modificaDivTrabalho(num) {
    let div = document.getElementById("divTrabalho");
    div.innerHTML = "";

    if (num > 5) {
        num = 5;
        document.getElementById("trabalhos").value = num;
    }

    if (num < 0) {
        num = 1;
        document.getElementById("trabalhos").value = num;
    }

    for (let cont = 1; cont <= num; cont++) {

        let lbl1 = document.createElement("label");
        lbl1.innerHTML = "<br>Empresa:<br>";
        lbl1.classList.add("eleTrabalho");
        lbl1.style = "display: inline;";

        let input1 = document.createElement("input");
        input1.type = "text";
        input1.classList.add("eleTrabalho");
        input1.name = "empresa" + cont;
        input1.style = "display: inline;";

        let lbl2 = document.createElement("label");
        lbl2.innerHTML = "<br>Cargo:<br>";
        lbl2.classList.add("eleTrabalho");
        lbl2.style = "display: inline;";

        let input2 = document.createElement("input");
        input2.type = "text";
        input2.classList.add("eleTrabalho");
        input2.name = "cargo" + cont;
        input2.style = "display: inline;";

        div.appendChild(lbl1);
        div.appendChild(input1);
        div.appendChild(lbl2);
        div.appendChild(input2);
    }
}