import React, { useState } from "react";
import { View, Text, TextInput, TouchableOpacity, Image } from "react-native";
import SyncStorage from "sync-storage";
import * as ImagePicker from "expo-image-picker";
import * as FileSystem from "expo-file-system";
import axios from "axios";
import styles from "./style";

export default function Postar({ route }) {
    const [texto, setTexto] = useState(null);
    const [imagem, setImagem] = useState(null);
    const [nomeImagem, setNomeImagem] = useState(null);

    async function selecaoImagem() {
        await ImagePicker.launchImageLibraryAsync({
            mediaTypes: ImagePicker.MediaTypeOptions.All,
            allowsEditing: false,
            aspect: [3, 2],
            quality: 1,
        })
            .then(function (data) {
                let nomeImagem = data.assets[0].uri;
                let corte = nomeImagem.split("/");
                nomeImagem = corte[corte.length - 1];
                setImagem(null);
                setImagem({ uri: data.assets[0].uri, nome: nomeImagem });

                if (data.canceled) {
                    console.log("Visualização cancelada!");
                }
            })
            .catch(function (err) {
                console.log("Erro na coleta de imagem: " + err);
            });
    }

    async function postar() {
        if(imagem != null){
            enviarFoto();
        }

        let dadosFoto = {
            texto: texto,
            nomeImagem: imagem.nomeImagem,
            email: SyncStorage.get("emailUser"),
            tipo: SyncStorage.get("tipoUser")
        };

        axios.post("http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Posts/Postar/", dadosFoto)
            .then(function (response) {
                setImagem(null);
            })
            .catch(function (err) {
                console.log("Erro no postar: " + err);
            });
    }

    async function enviarFoto() {
        const upload = new FormData();
        upload.append("imagem", imagem);

        await FileSystem.uploadAsync("http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Posts/SubirFoto/", imagem.uri, {
            httpMethod: "POST",
            uploadType: FileSystem.FileSystemUploadType.MULTIPART,
            fieldName: "imagem",
        })
            .then(function (response) {
                let resposta = response.body;
                let inicio = resposta.indexOf("{");
                let fim = resposta.lastIndexOf("}");
                let respostaJson = resposta.substring(inicio, fim + 1);
                let objeto = JSON.parse(respostaJson);
                setImagem(null);
                setImagem(objeto);
            })
            .catch(function (err) {
                console.log("Erro no upload: " + err);
            });

    }

    return (
        <View style={styles.principal}>
            <TextInput style={styles.input} placeholder="Texto da postagem:" multiline={true} value={texto} onChangeText={setTexto}
                placeholderTextColor="white" />
            <Text style={styles.textoImagem}>Imagem:</Text>
            <Text>Não obrigatório</Text>
            <TouchableOpacity style={styles.botao} onPress={selecaoImagem}>
                <Text style={styles.textoBotao}>Selecionar arquivo</Text>
            </TouchableOpacity>
            <Text>{imagem?.nomeImagem}</Text>
            <TouchableOpacity style={styles.botao} onPress={postar}>
                <Text style={styles.textoBotao}>Postar</Text>
            </TouchableOpacity>
        </View>
    );
}