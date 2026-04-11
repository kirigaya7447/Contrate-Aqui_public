import React from "react";
import { StyleSheet } from "react-native";

const styles = StyleSheet.create({
    body: {
        width: "100%",
        height: "100%",
        paddingLeft: 2,
        paddingRight: 2,
        borderWidth: 1,
        borderColor: "white",
        backgroundColor: "grey",
    },
    bemVindo: {
        width: "100%",
        height: "auto",
        backgroundColor: "#606060",
        fontSize: 40,
        textAlign: "center",
        color: "white",
        marginBottom: 20,
        borderRadius: 20,
        fontFamily: "serif",
    },
    containerInput: {
        width: "100%",
        alignItems: "center",
    },
    input: {
        width: "95%",
        fontSize: 20,
        marginTop: 30,
        padding: 1,
        borderColor: "black",
        borderWidth: 0.5,
    },
    button: {
        height: "auto",
        width: "auto",
        marginTop: 25,
        marginBottom: 15,
        padding: 5,
        color: "white",
        fontSize: 20,
        borderColor: "white",
        borderWidth: 3,
    },
    textLink: {
        marginLeft: 10,
        marginRight: 10,
        textAlign: "center",
        fontSize: 18,
        color: "white",
    },
    link: {
        fontSize: 16,
        color: "blue",
        textDecorationLine: "underline",
        textDecorationColor: "blue",
    },
    certo: {
        color: "green",
        fontSize: 18,
        marginRight: "auto",
        marginLeft: "auto",
    },
    erro: {
        color: "red",
        fontSize: 18,
        marginRight: "auto",
        marginLeft: "auto",
    },
});

export default styles;