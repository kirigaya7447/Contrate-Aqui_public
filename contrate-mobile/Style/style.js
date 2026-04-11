import { StyleSheet } from "react-native";
import { FontAwesome } from "@expo/vector-icons";

const styles = StyleSheet.create({

  container: {
    marginTop: 35,
    backgroundColor: "grey",
    alignItems: "center",
    justifyContent: "center",
  },
  titulo: {
    marginTop: 15,
    color: "white",
    fontSize: 25,
  },
  posts: {
    tabBarLabel: "Posts",
    tabBarActiveTintColor: "white",
    tabBarActiveBackgroundColor: "grey",
    tabBarInactiveBackgroundColor: "#606060",
    tabBarIcon: () => (<FontAwesome name="users" size={25} color="black" />),
  },
  vagas: {
    tabBarLabel: "Vagas",
    tabBarActiveTintColor: "white",
    tabBarActiveBackgroundColor: "grey",
    tabBarInactiveBackgroundColor: "#606060",
    tabBarIcon: () => (<FontAwesome name="suitcase" size={25} color="black" />),
  },
  login: {
    tabBarLabel: "Login",
    tabBarActiveTintColor: "white",
    tabBarActiveBackgroundColor: "grey",
    tabBarInactiveBackgroundColor: "#606060",
    tabBarIcon: () => (<FontAwesome name="sign-in" size={25} color="black" />),
  },
  perfil: {
    tabBarLabel: "Perfil",
    tabBarActiveTintColor: "white",
    tabBarActiveBackgroundColor: "grey",
    tabBarInactiveBackgroundColor: "#606060",
    tabBarIcon: () => (<FontAwesome name="user" size={25} color="black" />),
  },
  pesquisa:{
    tabBarLabel: "Pesquisa",
    tabBarActiveTintColor: "white",
    tabBarActiveBackgroundColor: "grey",
    tabBarInactiveBackgroundColor: "#606060",
    tabBarIcon: () => (<FontAwesome name="search" size={25} color="black"/>),
  },
});

export default styles;