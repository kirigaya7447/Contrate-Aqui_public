import { StyleSheet } from "react-native";

const styles = StyleSheet.create({
    principal: {
        backgroundColor: "grey",
    },
    post: {
        backgroundColor: "#707070",
        marginTop: 5,
        marginBottom: 15,
        marginHorizontal: 30,
        paddingTop: 10,
        paddingLeft: 5,
        paddingRight: 5,
        paddingBottom: 15,
        borderRadius: 10,
    },
    viewFED:{
        flexDirection: "row",
        justifyContent: "space-evenly",
        width: "100%",
    },
    emaildata:{
        fontSize: 14,
    },
    fotoPerfil:{
        width: 60,
        height: 60,
        maxWidth: 60,
        borderRadius: 50,
        resizeMode: "center",
        flex: 2,
    },
    textoPost:{
        marginTop: 5,
        marginBottom: 5,
        textAlign: "center",
    },
    imagem:{
        height: 160,
        width: 180,
        marginTop: 5,
        marginLeft: "auto",
        marginRight: "auto",
        marginBottom: 10,
        resizeMode: "stretch",
    },
    interesseView:{
        marginTop: 15,
        width: "100%",
        flexDirection: "row",
        justifyContent: "space-evenly",
    },
    numInteresse:{
        fontSize: 14,
    },
    botaoInteressado:{
        width: 130,
        height: 20,
        backgroundColor: "transparent",
        fontSize: 12,
        borderColor: "white",
        borderWidth: 1,
        borderRadius: 15,
        alignItems: "center",
    },
    textoBotaoInteresse:{
        marginHorizontal: 2,
        color: "white",
    },
    menuPosts:{
        flexDirection: "row",
        justifyContent: "space-between",
    },
    botao:{
        marginLeft: "auto",
        marginRight: "auto",
        borderWidth: 5,
        borderColor: "white",
    },
    textoBotao:{
        fontSize: 15,
        backgroundColor: "white",
    },
});

export default styles;