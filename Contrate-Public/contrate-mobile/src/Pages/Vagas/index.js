import React, { useState, useEffect } from "react";
import { View, ScrollView, Text, TextInput, TouchableOpacity, FlatList } from "react-native";
import styles from "./style";
import SyncStorage from "sync-storage";
import axios from "axios";

//https://www.positronx.io/react-native-table-component-tutorial-with-example/

export default function Vagas({ navigation }) {

    const [pesquisa, setPesquisa] = useState(null);
    const [vagas, setVagas] = useState(null);
    //Dados do vagas: id, idVaga, idEmpresa, oferta, descricao, requisitos, numVaga, interessados, nome, email

    async function buscarVagas() {
        if (pesquisa != null) {
            await axios.get("http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/src/Components/PHP/ExtraiVagas/index.php/?pesquisa=" + pesquisa)
                .then(function (response) {
                    setVagas(response.data);
                })
                .catch(function (err) {
                    console.log("Erro no vagas com pesquisa: " + err);
                });
        }
        else {
            await axios.get("http://" + SyncStorage.get("ipPc") + "/Contrate-Aqui/contrate-mobile/src/Components/PHP/ExtraiVagas/")
                .then(function (response) {
                    setVagas(response.data);
                })
                .catch(function (err) {
                    console.log("Erro no vagas sem pesquisa: " + err);
                });
        }
    }

    useEffect(() => {
        buscarVagas();
    }, [pesquisa]);

    return (
        <View style={styles.viewTotal}>
            <View>
                <TextInput style={styles.input} placeholder="Busque por uma vaga, quantidade de vagas ou nome da empresa:" value={pesquisa} onChangeText={setPesquisa} multiline={true}/>
                {pesquisa != null
                    ?
                    <TouchableOpacity style={styles.botao}>
                        <Text onPress={() => { setPesquisa(null) }} style={styles.botaoTexto}>Limpar</Text>
                    </TouchableOpacity>
                    :
                    null}
            </View>
            <View style={styles.cabecalhoTabel}>
                <Text style={styles.gradeCabecalho}>Empresa:</Text>
                <Text style={styles.gradeCabecalho}>Vaga ofertada:</Text>
                <Text style={styles.gradeCabecalho}>Número de vagas:</Text>
                <Text style={styles.gradeCabecalho}>Interessado?</Text>
            </View>
            <ScrollView>
                <FlatList data={vagas} renderItem={({ item }) => {
                    return (
                        <View style={styles.viewLista}>
                            <TouchableOpacity style={styles.gradeLista} onPress={() => navigation.navigate("VerPerfil", {
                                email: item?.email,
                                tipo: "Empresa"
                            })}>
                                <Text>{item?.nome}</Text>
                            </TouchableOpacity>
                            <Text style={styles.gradeLista}>{item?.oferta}</Text>
                            <Text style={styles.gradeLista}>{item?.numVaga}</Text>
                            <TouchableOpacity onPress={() => { }}>
                                <Text style={styles.gradeListaLink}>Estou interessado</Text>
                            </TouchableOpacity>
                        </View>
                    );
                }} keyExtractor={(item) => { item.id }} />
            </ScrollView>
        </View>
    );
}

