import { StyleSheet } from "react-native";

const styles = StyleSheet.create({
    viewTotal: {
        backgroundColor: "grey",
    },
    input: {
        fontSize: 14,
        color: "white",
        width: "90%",
        height: 47,
        borderColor: "white",
        borderWidth: 1,
        marginTop: 20,
        marginLeft: "auto",
        marginRight: "auto",
        marginBottom: 10,
        paddingLeft: 2,
    },
    botao: {
        borderColor: "white",
        backgroundColor: "red",
        borderWidth: 3,
        marginTop: 15,
        marginLeft: "auto",
        marginRight: "auto",
        marginBottom: 20,
    },
    botaoTexto: {
        color: "white",
        paddingTop: 5,
        marginLeft: "auto",
        marginRight: "auto",
        paddingBottom: 5,
    },
    cabecalhoTabel: {
        flexDirection: "row",
        justifyContent: "space-evenly",
    },
    gradeCabecalho: {
        fontSize: 13,
        width: 90,
        height: "auto",
        borderWidth: 0.5,
        borderColor: "black",
        marginTop: 15,
        paddingLeft: 2,
    },
    viewLista: {
        marginTop: 15,
        flexDirection: "row",
        justifyContent: "space-evenly",
    },
    gradeLista: {
        fontSize: 12,
        width: 90,
        height: "auto",
        borderWidth: 0.5,
        borderColor: "black",
        marginTop: 0.2,
        paddingLeft: 5,
        
    },
    gradeListaLink: {
        fontSize: 12,
        width: 90,
        height: "auto",
        color: "blue",
        textDecorationLine: "underline",
        textDecorationColor: "blue",
        borderWidth: 0.5,
        borderColor: "black",
        marginTop: 0.2,
        paddingLeft: 2,
    },
});

export default styles;