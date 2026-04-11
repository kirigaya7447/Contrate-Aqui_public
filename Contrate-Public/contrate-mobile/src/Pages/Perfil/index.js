import React, { useState, useEffect } from "react";
import { View, Text, Image, TextInput, TouchableOpacity, ScrollView } from "react-native";
import { MaskedTextInput } from "react-native-mask-text";
import Checkbox from "expo-checkbox";
import axios from "axios";
import SyncStorage from "sync-storage";
import styles from "./style";

export default function Perfil() {
    const [carregar, setCarregar] = useState(true);

    const [dados, setDados] = useState([]);
    const [id, setId] = useState(null);
    const [mensagemConta, setMensagemConta] = useState("Conta logada!");
    const [mensagemEditar, setMensagemEditar] = useState("");

    const [nome, setNome] = useState(null);
    const [email, setEmail] = useState(SyncStorage.get("emailUser"));
    const [tipo, setTipo] = useState(SyncStorage.get("tipoUser"));
    const [estado, setEstado] = useState(null);
    const [cidade, setCidade] = useState(null);
    const [bairro, setBairro] = useState(null);
    const [foto, setFoto] = useState(null);
    const [bio, setBio] = useState(null);

    //Se for colaborador
    const [data, setData] = useState(null);
    const [area, setArea] = useState(null);
    const [experiencia, setExperiencia] = useState(null);
    const [procurando, setProcurando] = useState(null);
    const [proEmp, setProEmp] = useState(false);
    const [proEst, setProEst] = useState(false);
    const [proJov, setProJov] = useState(false);
    const [proTra, setProTra] = useState(false);

    //Se for empresa
    const [cnpj, setCnpj] = useState(null);
    const [telefone, setTelefone] = useState(null);
    const [trabalho, setTrabalho] = useState(null);
    const [estagio, setEstagio] = useState(null);
    const [estagioSim, setEstagioSim] = useState(false);
    const [estagioNao, setEstagioNao] = useState(false);

    //Faz a call dos dados
    async function carregarDados() {
        if (SyncStorage.get("emailUser") != null) {

            await axios.post("http://" + SyncStorage.get("ipPc") +
                "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Perfil/DadosUser/", { email: email })
                .then(function (response) {
                    //envia os dados para a formatação e os retorna
                    setarDados(formataDados(response.data));
                })
                .catch(function (err) {
                    console.log("Erro na busca: " + err);
                });
        }
        else {
            console.log("Vazio o id!");
        }
    }

    //formata os dados recebidos
    function formataDados(object) {
        if (object.tipo === "Colaborador") {

            //2005-11-12
            let dia = object.data.substring(8, 10);
            let mes = object.data.substring(5, 7);
            let ano = object.data.substring(0, 4);
            object.data = dia + "/" + mes + "/" + ano;

            //tipo/tipo
            let procurando = object.procurando.split("/");

            if (procurando.length == 1) {
                object.procurando = procurando[0].replace("/", " ");
            }
            else {
                object.procurando = object.procurando.replace("/", ", ");
            }
        }

        if (object.foto == null || object.foto == "") {
            object.foto = "http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/Images/Style/Sem-foto.jpeg";
        }
        else {
            object.foto = "http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/DadosUsers/ImagensPerfil/" + object.foto;
        }

        return object;
    }

    //define os dados nas variáveis locais
    function setarDados(response) {
        setId(response.id);
        setNome(response.nome);
        setEmail(response.email);
        setEstado(response.estado);
        setCidade(response.cidade);
        setBairro(response.bairro);
        setFoto(response.foto);
        setBio(response.bio);

        if (tipo === "Colaborador") {
            setData(response.data);
            setArea(response.area);
            setExperiencia(response.experiencia);
            setProcurando(response.procurando);

            //seta os booleans das checkbox do col
            verificaProcurando(response.procurando);
        }
        else {
            setCnpj(response.cnpj);
            setTelefone(response.telefone);
            setTrabalho(response.trabalho);
            setEstagio(response.estagio);

            //Seta checkbox da empresa
            verificaEstagio(response.estagio);
        }
    }

    //verifica qual o tipo de atividade o usuário busca
    function verificaProcurando(procurando) {
        if (procurando != null) {
            if (procurando.includes("Emprego")) {
                setProEmp(true);
            }
            if (procurando.includes("Estágio")) {
                setProEst(true);
            }
            if (procurando.includes("Jovem Aprendiz")) {
                setProJov(true);
            }
            if (procurando.includes("Trainee")) {
                setProTra(true);
            }
        }
    }

    //verifica se a empresa oferta estágios
    function verificaEstagio(estagio) {
        if (estagio === "Sim") {
            setEstagioSim(true);
            setEstagioNao(false);
        } else {
            setEstagioSim(false);
            setEstagioNao(true);
        }
    }

    //alterna entre oferta ou não de estágios 
    function alteraEstagio() {
        if (estagioSim) {
            setEstagioSim(false);
            setEstagioNao(true);
        }
        else {
            setEstagioSim(true);
            setEstagioNao(false);
        }
    }

    //organiza as variáveis e as prepara para serem enviadas para alteração
    function preparaEditar() {
        let dadosEditar;

        if (tipo === "Colaborador") {

            let procurandoEditar;
            if (proEmp) {
                procurandoEditar = "Emprego/";
            }
            if (proEst) {
                if (procurandoEditar != undefined) {
                    procurandoEditar = procurandoEditar + "Estágio/";
                }
                else {
                    procurandoEditar = "Estágio/";
                }
            }
            if (proJov) {
                if (procurandoEditar != undefined) {
                    procurandoEditar = procurandoEditar + "Jovem Aprendiz/";
                }
                else {
                    procurandoEditar = "Jovem Aprendiz/";
                }
            }
            if (proTra) {
                if (procurandoEditar != undefined) {
                    procurandoEditar = procurandoEditar + "Trainee";
                }
                else {
                    procurandoEditar = "Trainee";
                }
            }
            setProcurando(procurandoEditar);

            //12/11/2005
            let diaEditar = data.substring(0, 2);
            let mesEditar = data.substring(3, 5);
            let anoEditar = data.substring(6, 10);
            let dataEditar = anoEditar + "-" + mesEditar + "-" + diaEditar;


            dadosEditar = {
                id: id,
                nome: nome,
                email: email,
                tipo: tipo,
                estado: estado,
                cidade: cidade,
                bairro: bairro,
                data: dataEditar,
                experiencia: experiencia,
                bio: bio,
                area: area,
                procurando: procurandoEditar
            };
        } else {
            let estagioEditar;
            if (estagioSim) {
                estagioEditar = "Sim";
            }
            else {
                estagioEditar = "Não";
            }
            dadosEditar = {
                id: id,
                nome: nome,
                email: email,
                tipo: tipo,
                estado: estado,
                cidade: cidade,
                bairro: bairro,
                bio: bio,
                cnpj: cnpj,
                telefone: telefone,
                trabalho: trabalho,
                estagio: estagioEditar
            };
        }

        editar(dadosEditar);
    }

    //alteração dos dados do user
    async function editar(arrayDados) {
        await axios.post("http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Perfil/Editar/", arrayDados)
            .then(function (response) {
                if (response.data.funcionando == true) {
                    setMensagemEditar("Dados atualizados!");
                    setTimeout(function () { setMensagemEditar(null); }, 2500);
                }
                else {
                    setMensagemEditar("Erro ao editar seus dados, verifique por favor!");
                }
            })
            .catch(function (err) {
                console.log("Erro no editar: " + err);
                setMensagemEditar("Erro ao editar seus dados, verifique por favor!");
            });
    }

    //apaga os dados das variáveis e remove o user do software logado
    function logoff() {
        SyncStorage.remove("tipoUser");
        SyncStorage.remove("emailUser");
        setMensagemConta("Conta desvinculada!");

        setDados(null);
        setId(null);
        setNome(null);
        setEmail(null);
        setTipo(null);
        setEstado(null);
        setCidade(null);
        setBairro(null);
        setFoto(null);
        setBio(null);

        if (tipo === "Colaborador") {
            setData(null);
            setArea(null);
            setExperiencia(null);
            setProcurando(null);
            setProEmp(false);
            setProEst(false);
            setProJov(false);
            setProTra(false);
        }
        else {
            setCnpj(null);
            setTelefone(null);
            setTrabalho(null);
            setEstagio(null);
        }
    }

    //fica fazendo a busca de dados até setar os dados no array
    useEffect(() => {
        carregarDados();
        if (dados != null) {
            setCarregar(false);
        }
        else {
            setCarregar(true);

        }
    }, [carregar]);

    //View do colaborador
    function colaborador() {
        return (
            <View>
                <Text style={styles.texto}>Data de nascimento: </Text>
                <MaskedTextInput style={styles.input} mask="99/99/9999" placeholder="Sua data:" onChangeText={setData} keyboardType="numeric" value={data} />
                <Text style={styles.texto}>Área de interesse:</Text>
                <TextInput style={styles.input} placeholder="Sua área:" onChangeText={setArea} value={area} />
                <Text style={styles.texto}>Sua experiência:</Text>
                <TextInput style={styles.input} placeholder="Meses, anos ou semanas" onChangeText={setExperiencia} value={experiencia} />
                <Text style={styles.texto}>Está buscando:</Text>
                <Text></Text>
                <View style={styles.viewCheck}>
                    <Checkbox style={styles.checkbox} value={proEmp} onValueChange={setProEmp} />
                    <Text style={styles.textCheck}>Emprego</Text>
                    <Checkbox style={styles.checkbox} value={proEst} onValueChange={setProEst} />
                    <Text style={styles.textCheck}>Estágio</Text>
                </View>
                <View style={styles.viewCheck}>
                    <Checkbox style={styles.checkbox} value={proJov} onValueChange={setProJov} />
                    <Text style={styles.textCheck}>Jovem Aprendiz</Text>
                    <Checkbox style={styles.checkbox} value={proTra} onValueChange={setProTra} />
                    <Text style={styles.textCheck}>Trainee</Text>
                </View>
            </View>
        );
    }

    //View da empresa
    function empresa() {
        return (
            <View>
                <Text style={styles.texto}>Cnpj:</Text>
                <MaskedTextInput style={styles.input} mask="99.999.999/9999-99" placeholder="Cnpj da empresa:" onChangeText={setCnpj} keyboardType="numeric" value={cnpj} />
                <Text style={styles.texto}>Telefone:</Text>
                <MaskedTextInput style={styles.input} mask="(99) 99999-9999" placeholder="Telefone da empresa:" onChangeText={setTelefone} keyboardType="numeric" value={telefone} />
                <Text style={styles.texto}>Trabalhos ofertados:</Text>
                <TextInput style={styles.input} placeholder="Os trabalhos disponíveis:" onChangeText={setTrabalho} value={trabalho} />
                <Text style={styles.texto}>Oferta estágios?</Text>
                <View style={styles.viewCheck}>
                    <Checkbox style={styles.checkbox} value={estagioSim} onValueChange={alteraEstagio} />
                    <Text style={styles.textCheck}>Sim</Text>
                    <Checkbox style={styles.checkbox} value={estagioNao} onValueChange={alteraEstagio} />
                    <Text style={styles.textCheck}>Não</Text>
                </View>
            </View>
        );
    }

    return (
        <ScrollView style={styles.container}>
            <Image style={styles.foto} source={{ uri: foto }} />
            <Text style={styles.texto}>Nome:</Text>
            <TextInput style={styles.input} placeholder="Seu nome:" onChangeText={setNome} value={nome} />
            <Text style={styles.texto}>Bio:</Text>
            <TextInput style={styles.inputBio} placeholder="Conte mais sobre você:" onChangeText={setBio} value={bio} multiline={true} />
            <Text style={styles.texto}>E-mail:</Text>
            <TextInput style={styles.input} placeholder="Seu e-mail:" onChangeText={setEmail} value={email} />
            <Text style={styles.texto}>Estado:</Text>
            <TextInput style={styles.input} placeholder="Seu estado:" onChangeText={setEstado} value={estado} />
            <Text style={styles.texto}>Cidade:</Text>
            <TextInput style={styles.input} placeholder="Sua cidade:" onChangeText={setCidade} value={cidade} />
            <Text style={styles.texto}>Bairro:</Text>
            <TextInput style={styles.input} placeholder="Seu bairro:" onChangeText={setBairro} value={bairro} />
            {
                tipo === "Empresa"
                    ?
                    empresa()
                    :
                    tipo === "Colaborador"
                        ?
                        colaborador()
                        :
                        <Text style={styles.mensagemLogin}>Vá para o login para acessar a conta!</Text>
            }
            {
                mensagemConta === "Conta logada!"
                    ?
                    <TouchableOpacity style={styles.botao} onPress={preparaEditar}>
                        <Text style={styles.textoBotao}>Editar dados</Text>
                    </TouchableOpacity>
                    :
                    null
            }
            <Text style={styles.mensagemEditar}>{mensagemEditar}</Text>
            <Text style={styles.mensagemConta}>Status da conta: {mensagemConta}</Text>
            <TouchableOpacity style={styles.botaoLogoff} onPress={logoff}>
                <Text style={styles.textoLogoff}> Sair da conta</Text>
            </TouchableOpacity>
        </ScrollView>
    );
}