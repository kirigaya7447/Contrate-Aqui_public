import React, { useState, useEffect } from "react";
import { View, Text, Image, ScrollView, FlatList, TouchableOpacity } from "react-native";
import SyncStorage from "sync-storage";
import axios from "axios";
import styles from "./style";

export default function Posts({ navigation }) {
    const [posts, setPosts] = useState([]);

    async function buscarDados() {
        if (SyncStorage.get("emailUser") != null) {
            switch (SyncStorage.get("tipoUser")) {
                case "Colaborador":
                    await axios.get("http://" + SyncStorage.get("ipPc") +
                        "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Posts/ExtraiPosts/index.php/?tipo=Colaborador")
                        .then(function (dados) {
                            setPosts(formataDados(dados.data));
                        })
                        .catch(function (err) {
                            console.log("Erro: " + err);
                        });
                    break;

                case "Empresa":
                    await axios.get("http://" + SyncStorage.get("ipPc") +
                        "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Posts/ExtraiPosts/index.php/?tipo=Empresa")
                        .then(function (dados) {
                            setPosts(formataDados(dados.data));
                        })
                        .catch(function (err) {
                            console.log("Erro: " + err);
                        });
                    break;
                default:
                    console.log("Chorei: " + SyncStorage.get("tipoUser"));
                    break;
            }
        }
        else {
            await axios.get("http://" + SyncStorage.get("ipPc") +
                "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Posts/ExtraiPosts/")
                .then(function (dados) {
                    setPosts(formataDados(dados.data));
                })
                .catch(function (err) {
                    console.log("Erro: " + err);
                });
        }
    }

    function formataDados(object) {
        for (let cont = 0; cont < object.length; cont++) {
            if (object[cont].fotoUser == null) {
                object[cont].fotoUser = "http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/Style/Images/Sem-foto.jpeg";
            }
            else {
                object[cont].fotoUser = "http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/DadosUsers/ImagensPerfil/" + object[cont].fotoUser;
            }

            let data = object[cont].data;
            let dataFormat = data.split(" ");
            dataFormat = dataFormat[0];
            let dia = dataFormat.substring(8, 10);
            let mes = dataFormat.substring(5, 7);
            let ano = dataFormat.substring(0, 4);
            let dataFinal = dia + "/" + mes + "/" + ano;
            object[cont].data = dataFinal;

            if (object[cont].imagem != null) {
                object[cont].imagem = "http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/DadosUsers/ImagensPost/" + object[cont].imagem;
            }
        }
        return object;
    }

    useEffect(() => {
        buscarDados();
    }, []);

    return (
        <View>
            <View style={styles.menuPosts}>
                {
                    SyncStorage.get("emailUser") == null
                        ?
                        null
                        :
                        SyncStorage.get("emailUser") == ""
                            ?
                            null
                            :
                            <TouchableOpacity style={styles.botao} onPress={() => navigation.navigate("Postar")}>
                                <Text style={styles.textoBotao}>Postar</Text>
                            </TouchableOpacity>
                }
            </View>
            <ScrollView style={styles.principal}>
                <FlatList data={posts} renderItem={({ item }) => {
                    return (
                        <View style={styles.post}>
                            <View style={styles.viewFED}>
                                <TouchableOpacity onPress={() => navigation.navigate("VerPerfil",
                                    {
                                        email: item?.emailUser,
                                        tipo: item?.tipoUser

                                    }
                                )}>
                                    <Image style={styles.fotoPerfil} source={{ uri: item?.fotoUser }} />
                                </TouchableOpacity>
                                <Text style={styles.emaildata} onPress={() => navigation.navigate("VerPerfil",
                                    {
                                        email: item?.emailUser,
                                        tipo: item?.tipoUser

                                    }
                                )}>{item?.nomeUser} postou em {item?.data}</Text>
                            </View>
                            {
                                item.imagem != null ?
                                    <Image style={styles.imagem} source={{ uri: item?.imagem }} /> :
                                    <View></View>
                            }
                            <Text style={styles.textoPost}>{item?.texto}</Text>
                            <View style={styles.interesseView}>
                                <Text style={styles.numInteresse}>Total de interssados: {item?.numInteressados}</Text>
                                {
                                    SyncStorage.get("emailUser") != null
                                        ?
                                        <TouchableOpacity style={styles.botaoInteressado}>
                                            <Text style={styles.textoBotaoInteresse}>Estou interessado</Text>
                                        </TouchableOpacity>
                                        :
                                        null
                                }
                            </View>
                        </View>
                    )
                }} keyExtractor={(item) => { item.id }} />
            </ScrollView>
        </View>
    );
}