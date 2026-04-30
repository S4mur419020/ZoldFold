import { createContext, useContext, useState, useEffect } from "react";
import api from '../serve/api';

const AdatContext = createContext();

export const AdatProvider = ({ children }) => {
    const [bejegyzesLista, setBejegyzesLista] = useState([]);
    const [tevekenysegLista, setTevekenysegLista] = useState([]);

    const getLista = async (vegpont, callBack) => {
        const { data } = await api.get(vegpont);
        callBack(data);
    };

    const postAdat = async ({ ...adat }, vegpont) => {
        try {
            await api.post(vegpont, adat);
            getLista("api/bejegyzes", setBejegyzesLista);
        } catch (error) {
            console.log(error);
        }
    };

    useEffect(() => {
        getLista("api/bejegyzes", setBejegyzesLista);
        getLista("api/tevekenyseg", setTevekenysegLista);
    }, []);

    return (
        <AdatContext.Provider
            value={{ bejegyzesLista, tevekenysegLista, postAdat }}
        >
            {children}
        </AdatContext.Provider>
    );
};

export default function useAdatContext() {
    return useContext(AdatContext);
}