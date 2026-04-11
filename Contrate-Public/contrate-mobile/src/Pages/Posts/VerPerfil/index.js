import React, { useState, useEffect } from "react";
import { View, ScrollView, Text, Image, TouchableOpacity } from "react-native";
import axios from "axios";
import SyncStorage from "sync-storage";
import styles from "./style";

export default function VerPerfil({ route }) {
    const [email, setEmail] = useState(null);
    const [tipo, setTipo] = useState(null);

    const [posts, setPosts] = useState([]);
    const [dados, setDados] = useState([]);

    const [nome, setNome] = useState(null);
    const [estado, setEstado] = useState(null);
    const [cidade, setCidade] = useState(null);
    const [bairro, setBairro] = useState(null);
    const [foto, setFoto] = useState(null);
    const [bio, setBio] = useState(null);

    //Colaborador
    const [data, setData] = useState(null);
    const [experiencia, setExperiencia] = useState(null);
    const [area, setArea] = useState(null);
    const [procurando, setProcurando] = useState(null);

    //Empresa
    const [cnpj, setCnpj] = useState(null);
    const [telefone, setTelefone] = useState(null);
    const [trabalho, setTrabalho] = useState(null);
    const [estagio, setEstagio] = useState(null);
    const [avaliacao, setAvaliacao] = useState(null);
    const [numAvaliacao, setNumAvaliacao] = useState(null);
    const [emailAvaliacao, setEmailAvaliacao] = useState(null);

    async function buscar() {
        await axios.post("http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Posts/ExtraiVerPerfil/", { email: email, tipo: tipo })
            .then(function (resposta) {
                setDados(formatarDados(resposta.data));
            })
            .catch(function (err) {
                console.log("Erro retornado no VerPerfil: " + err);
            })
    }

    function formatarDados(object) {
        /*data, foto e procurando*/
        if (object.foto == null || object.foto == "") {
            object.foto = "http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/Style/Images/Sem-foto.jpeg";
        }
        else {
            object.foto = "http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/DadosUsers/ImagensPerfil/" + object.foto;
        }
        if (tipo === "Colaborador") {
            //2005-11-12
            let data = object.data;
            let ano = data.substring(0, 4);
            let mes = data.substring(5, 7);
            let dia = data.substring(8, 10);
            object.data = dia + "/" + mes + "/" + ano;

            //email/email
        }
        else {
            switch (object.estagio) {
                case "Sim":
                    object.estagio = "Oferece estágios";
                    break;
                case "Não":
                    object.estagio = "Não oferece estágios";
                    break;
            }
        }
        return object;
    }

    function setarDados() {
        setNome(dados.nome);
        setEstado(dados.estado);
        setCidade(dados.cidade);
        setBairro(dados.bairro);
        setBio(dados.bio);
        setFoto(dados.foto);
        if (tipo === "Colaborador") {
            setData(dados.data);
            setExperiencia(dados.experiencia);
            setArea(dados.area);

            if (dados.procurando != null && dados.procurando != undefined) {
                let corta = dados.procurando.split("/");
                if (corta.length <= 2 && corta[1] != null) {
                    setProcurando(dados.procurando.replace("/", " "));
                }
                else {
                    setProcurando(dados.procurando.replace("/", ", "));
                }
            }
        }
        else {
            setCnpj(dados.cnpj);
            setTelefone(dados.telefone);
            setTrabalho(dados.trabalho);
            setEstagio(dados.estagio);
            setAvaliacao(dados.avaliacao);
            setNumAvaliacao(dados.numAvaliacao);
            setEmailAvaliacao(dados.emailAvaliacao);
        }
    }

    useEffect(() => {
        setEmail(route.params.email);
        setTipo(route.params.tipo);
        buscar();
        if (dados) {
            setarDados();
        }
    }, [dados]);

    function colaborador() {
        return (
            <View>
                <Text style={styles.text}>
                    <Text style={styles.negrito}>Nascido em: </Text>
                    {data}</Text>
                <Text style={styles.text}>Tem {experiencia} de experiencia</Text>
                <Text style={styles.text}>
                    <Text style={styles.negrito}>Procura algo na área de: </Text>
                    {area}</Text>
                <Text style={styles.text}>
                    <Text style={styles.negrito}>Busca estes tipos de vagas: </Text>
                    {procurando}</Text>
            </View>
        );
    }

    function empresa() {
        return (
            <View>
                <Text style={styles.text}>
                    <Text style={styles.negrito}>Sob o cnpj: </Text>
                    {cnpj}</Text>
                <Text style={styles.text}>
                    <Text style={styles.negrito}>Telefone: </Text>
                    {telefone}</Text>
                <Text style={styles.text}>
                    <Text style={styles.negrito}>Oferta estas vagas: </Text>
                    {trabalho}</Text>
                <Text style={styles.text}>{estagio}</Text>
                <Text style={styles.text}>Empresa avaliada em {avaliacao} estrelas</Text>
            </View>
        );
    }

    return (
        <ScrollView style={styles.base}>
            <Text style={styles.text}>Dados de {nome}:</Text>
            <Image style={styles.foto} source={{ uri: foto }} />
            {
                bio == null
                    ?
                    null
                    :
                    bio == ""
                        ?
                        null
                        :
                        <Text style={styles.textBio}>{bio}</Text>
            }
            <Text style={styles.text}>
                <Text style={styles.negrito}>E-mail: </Text>
                {email}</Text>
            <Text style={styles.text}>Mora em {estado}, na cidade de {cidade}, no bairro {bairro}</Text>
            {tipo === "Colaborador" ? colaborador() : empresa()}
        </ScrollView>
    );
}