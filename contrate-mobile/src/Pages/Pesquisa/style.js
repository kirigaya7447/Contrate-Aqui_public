import { StyleSheet } from "react-native";

const styles = StyleSheet.create({
    viewCompleta: {
        backgroundColor: "grey",
        height: "100%",
        width: "100%",
    },
    viewFixa: {
        width: "100%",
    },
    pesquisaInput: {
        width: "70%",
        backgroundColor: "#707070",
        color: "white",
        fontSize: 17,
        marginTop: 5,
        marginLeft: "auto",
        marginRight: "auto",
        paddingLeft: 7,
    },
    btnLimpar: {
        backgroundColor: "red",
        borderColor: "white",
        borderWidth: 2,
        marginTop: 3,
        marginLeft: "auto",
        marginRight: "auto",

    },
    btnLimparTexto: {
        color: "white",
        fontSize: 15,
        marginLeft: "auto",
        marginRight: "auto",
    },
    erroResultados:{
        fontSize: 20,
        backgroundColor: "red",
        color: "white",
        marginTop: 30,
        marginLeft: "auto",
        marginRight: "auto",
        borderRadius: 10,
    },
    resultados:{
        height: "auto",
        width: "100%",
    },
    viewResultadosAll:{
        width: "100%",
        flexDirection: "row",
        justifyContent: "space-evenly",
    },
    viewResultados: {
        height: "auto",
        width: "90%",
        marginTop: 5,
        marginLeft: 10,
        marginBottom: 5,
        flexDirection: "row",
        justifyContent: "space-evenly",
        textAlign: "center",
    },
    fotoResultados: {
        height: 90,
        width: 90,
        borderRadius: 50,
        resizeMode: "center",
    },
    emailResultados: {
        fontSize: 18,
        fontWeight: "bold",
        marginTop: "auto",
        marginLeft: 2,
        marginBottom:"auto",
    },
});

export default styles;