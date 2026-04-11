import React, { useState, useEffect } from "react";
import { View, ScrollView, Text, TextInput, Image, TouchableOpacity, FlatList } from "react-native";
import axios from "axios";
import SyncStorage from "sync-storage";
import styles from "./style";

export default function Pesquisa({navigation}) {
    const [pesquisa, setPesquisa] = useState(null);
    const [resultados, setResultados] = useState(null);
    const [erroResultados, setErroResultados] = useState(null);

    //apaga qualquer coisa que já esteja escrita na pesquisa e remove os resultados
    function limpar() {
        setPesquisa(null);
        setResultados(null);
    }

    //busca os dados relacionados ao digitado pelo usuário
    async function pesquisar() {
        if (pesquisa != null && pesquisa != "") {
            setErroResultados(null);

            await axios.get("http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/src/Components/PHP/Pesquisa/?pesquisa=" + pesquisa)
                .then(function (response) {
                    if (response.data.erro != true) {
                        setResultados(formataDados(response.data));
                    }
                    else {
                        setErroResultados("Você deve inserir algum dado no campo acima para realizar a pesquisa!!");
                    }
                })
                .catch(function (err) {
                    console.log("Erro no pesquisa: " + err);
                })
        }
        else {
            setErroResultados("Você deve inserir algum dado no campo acima para realizar a pesquisa!");
        }
    }

    
    function formataDados(array) {
        for (let cont = 0; cont < array.length; cont++) {
            //id, email e foto
            if (array[cont].foto == null) {
                array[cont].foto = "http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/Style/Images/Sem-foto.jpeg";
            }
            else {
                array[cont].foto = "http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/DadosUsers/ImagensPerfil/" + array[cont].foto;
            }
        }
        return array;
    }

    useEffect( () => {
        pesquisar()
    }, [pesquisa]);

    return (
        <View style={styles.viewCompleta}>
            <View style={styles.viewFixa}>
                <TextInput style={styles.pesquisaInput} placeholder="Digite algo para começar a busca:" value={pesquisa} onChangeText={setPesquisa} />
                {
                    pesquisa != null
                        ?
                        <TouchableOpacity style={styles.btnLimpar} onPress={limpar}>
                            <Text style={styles.btnLimparTexto}>Limpar</Text>
                        </TouchableOpacity>
                        :
                        null
                }
                <Text style={styles.erroResultados}>{erroResultados}</Text>
            </View>
            <ScrollView style={styles.resultados}>
                <View style={styles.viewResultadosAll}>
                {
                    resultados != null
                        ?
                        <FlatList data={resultados} renderItem={({ item }) => {
                            return (
                                <View style={styles.viewResultados}>
                                    <TouchableOpacity onPress={() => navigation.navigate("VerPerfil", {
                                        email: item?.email,
                                        tipo: item?.tipo,
                                    }
                                    )}>
                                        <Image style={styles.fotoResultados} source={{ uri: item?.foto }} />
                                    </TouchableOpacity>
                                    <Text style={styles.emailResultados} onPress={() => navigation.navigate("VerPerfil", {
                                        email: item?.email,
                                        tipo: item?.tipo,
                                    }
                                    )}>{item?.nome}</Text>
                                </View>
                            );
                        }} />
                        :
                        null
                }
                </View>
            </ScrollView>
        </View>
    );
}