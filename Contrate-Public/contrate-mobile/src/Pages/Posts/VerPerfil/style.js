import { StyleSheet } from "react-native";

const styles = StyleSheet.create({
    base:{
        backgroundColor: "grey",
        height: "100%",
        width: "100%",
    },
    text:{
        color: "white",
        fontSize: 18,
        textAlign: "center",
        marginTop: 45,
        marginLeft: 5,
        marginRight: 5,
    },
    negrito:{
        fontWeight: "bold",
    },
    textBio:{
        height: "auto",
        color: "white",
        fontSize: 20,
        textAlign: "center",
        marginTop: 15,
        borderWidth: 3,
        marginLeft: 10,
        marginRight: 10,
        paddingLeft: 5,
        paddingRight: 5,
        borderColor: "black",
    },
    foto:{
        height: 200,
        width: 200,
        resizeMode: "center",
        marginTop: 20,
        marginLeft: "auto",
        marginRight: "auto",
        borderRadius: 50,
    },
    
});

export default styles;