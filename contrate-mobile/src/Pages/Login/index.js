import React, { useState } from "react";
import { ScrollView, View, Text, TextInput, TouchableOpacity, Linking } from "react-native";
import SyncStorage from "sync-storage";
import axios from "axios";
import styles from "./style";

export default function Login() {
    const [loginEfetuado, setLoginEfetuado] = useState([]);
    const [visiblePassword, setVisiblePassword] = useState(true);
    const [textVisible, setTextVisible] = useState("Visualizar");
    const [email, setEmail] = useState(null);
    const [senha, setSenha] = useState(null);
    const [mensagemCerto, setMensagemCerto] = useState(null);
    const [mensagemErro, setMensagemErro] = useState(null);

    //altera a visibilidade do texto do input
    function verSenha() {
        if (visiblePassword) {
            setVisiblePassword(false);
            setTextVisible("Esconder");
        }
        else {
            setVisiblePassword(true);
            setTextVisible("Visualizar");
        }
    }

    //coleta as variáveis e faz a verificação dos dados do user
    async function login() {
        await axios.post("http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Login/", { email: email, senha: senha })
            .then(function (resposta) {

                if (resposta.data.password) {
                    SyncStorage.set("emailUser", resposta.data.email);
                    SyncStorage.set("tipoUser", resposta.data.tipo);
                    setLoginEfetuado(resposta.data);
                    setEmail(null);
                    setSenha(null);
                    setMensagemCerto("Login efetuado. Seus dados já estão disponíveis!");
                    setMensagemErro(null);
                    setTimeout(function () {
                        setMensagemCerto(null);
                    }, 2000);
                }
                else {
                    setMensagemCerto(null);
                    setMensagemErro("Erro ao fazer login! Usuário ou senha incorretos!");
                }
            })
            .catch(function (erro) {
                console.log("Erro no login: " + erro);
            });
    }

    return (
        <ScrollView style={styles.body}>
            <View style={styles.bemVindo}>
                <Text style={styles.bemVindo}>Seja bem vindo ao Contrate Aqui!</Text>
            </View>
            <View style={styles.containerInput}>
                <TextInput style={styles.input} placeholder="E-mail:" value={email} onChangeText={setEmail} />
                <TextInput style={styles.input} placeholder="Senha:" secureTextEntry={visiblePassword} value={senha} onChangeText={setSenha} />
                <TouchableOpacity onPress={verSenha}>
                    <Text style={styles.button}> {textVisible}</Text>
                </TouchableOpacity>
                <TouchableOpacity onPress={login}>
                    <Text style={styles.button}> Fazer login</Text>
                </TouchableOpacity>
                <Text style={styles.erro}>{mensagemErro}</Text>
                <Text style={styles.certo}>{mensagemCerto}</Text>
                <Text style={styles.textLink}>Se não possui uma conta,
                    <Text style={styles.link} onPress={() => { Linking.openURL("http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/Contrate%20Web/Cadastro/") }}> crie uma agora através deste link</Text>
                </Text>
            </View>
        </ScrollView>
    );
}