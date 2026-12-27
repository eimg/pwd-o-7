import { useState, createContext, useContext } from "react";

const AppContext = createContext();

function Title() {
    const count = useContext(AppContext);

    return <h1>Hello Context ({count})</h1>;
}

function Toolbar() {
    return <div>
        <Title />
    </div>
}

function Header() {
    return <div>
        <Toolbar />
    </div>
}

export default function App() {
    const [count, setCount] = useState(0);

    return <AppContext.Provider value={count}>
        <Header />

        <button onClick={() => setCount(count + 1)}>
            Increase
        </button>
    </AppContext.Provider>
}
