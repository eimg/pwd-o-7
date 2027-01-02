import { useEffect, useMemo, useState } from "react"

function doSomething() {
    console.log("Doing something...");
}

export default function App() {
    const [count, setCount] = useState(0);

    useEffect(() => {
        doSomething();
    }, []); 

    return <div>
        <h1>Hello Hooks ({count})</h1>
        <button onClick={() => setCount(count + 1)}>+</button>
    </div>
}
