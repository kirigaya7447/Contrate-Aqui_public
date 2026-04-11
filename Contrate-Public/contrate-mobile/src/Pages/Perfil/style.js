import { StyleSheet } from "react-native";

const styles = StyleSheet.create({
    container:{
        backgroundColor: "grey",
        height: "100%",
    },
    foto:{
        height: 250,
        width: 200,
        marginTop: 15,
        marginRight: "auto",
        marginLeft: "auto",
        marginBottom: 15,
        borderRadius: 60,
        resizeMode: "contain",
    },
    texto:{
        marginLeft: 8,
        marginRight: 10,
        marginTop: 10,
        fontSize: 18,
    },
    input:{
        height: 35,
        width: "auto",
        marginLeft: 10,
        marginRight: 15,
        paddingLeft: 5,
        borderWidth: 2,
        borderColor: "white",
        color: "white",
    },
    inputBio:{
        height: 100,
        width: "auto",
        fontSize: 16,
        marginLeft: 10,
        marginRight: 15,
        paddingLeft: 5,
        borderWidth: 2,
        borderColor: "white",
        color: "white",
    },
    botao:{
        marginTop: 15,
        marginLeft: "auto",
        marginRight: "auto",
        marginBottom: 15,
        borderWidth: 3,
        borderColor: "white",
        textAlign: "center",
    },
    textoBotao:{
        color: "white",
        fontSize: 20,
    },
    viewCheck:{
        flexDirection: "row",
        justifyContent: "space-between",
        marginTop: 5,
        marginLeft: "auto",
        marginRight: "auto",
        marginBottom: 10,
    },
    checkbox:{
        marginLeft: 10,
    },
    textCheck:{
        fontSize: 19,
        color: "white",
        marginLeft: 2,
    },
    mensagemEditar:{
        fontSize: 18,
        color: "yellow",
        marginLeft: "auto",
        marginRight: "auto",
    },
    mensagemConta:{
        fontSize: 18,
        color: "green",
        marginLeft: "auto",
        marginRight: "auto",
    },
    botaoLogoff:{
        borderWidth: 2,
        borderColor: "red",
        marginTop: 5,
        marginLeft: "auto",
        marginRight: "auto",
        marginBottom: 15,
    },
    textoLogoff:{
        color: "red",
        fontSize: 18,
    },
    mensagemLogin:{
        fontSize: 22,
        color: "red",
        marginTop: 15,
        marginLeft: "auto",
        marginRight: "auto",
    },
});

export default styles;