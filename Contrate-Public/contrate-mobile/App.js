import React from "react";
import SyncStorage from "sync-storage";
import { NavigationContainer } from "@react-navigation/native";
import { createBottomTabNavigator } from "@react-navigation/bottom-tabs";
import { createStackNavigator } from "@react-navigation/stack";

import styles from "./Style/style.js";
import Login from "./src/Pages/Login/";
import Posts from "./src/Pages/Posts/";
import Perfil from "./src/Pages/Perfil/";
import Vagas from "./src/Pages/Vagas/";
import VerPerfil from "./src/Pages/Posts/VerPerfil/";
import Postar from "./src/Pages/Posts/Postar/";
import Pesquisa from "./src/Pages/Pesquisa/";

const navegaBottom = createBottomTabNavigator();
const navegaStack = createStackNavigator();

SyncStorage.set("ipPc", "192.168.1.113:70");

export default function App() {

  function BottomNavigate() {
    return (
      <navegaBottom.Navigator>
        <navegaBottom.Screen name="Posts" component={Posts} options={styles.posts} />
        <navegaBottom.Screen name="Vagas" component={Vagas} options={styles.vagas} />
        <navegaBottom.Screen name="Pesquisa de pessoas e empresas" component={Pesquisa} options={styles.pesquisa} />
        {
          SyncStorage.get("emailUser") == null
            ?
            <navegaBottom.Screen name="Faça login para utilizar todo o app" component={Login} options={styles.login} />
            :
            <navegaBottom.Screen name="Meus dados" component={Perfil} options={styles.perfil} />
        }
      </navegaBottom.Navigator>
    );
  }

  return (
    <NavigationContainer>
      <navegaStack.Navigator>
        <navegaStack.Screen name="App" component={BottomNavigate} />
        <navegaStack.Screen name="VerPerfil" component={VerPerfil} />
        <navegaStack.Screen name="Postar" component={Postar} />
      </navegaStack.Navigator>
    </NavigationContainer>
  );
}