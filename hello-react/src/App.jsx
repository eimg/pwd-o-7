import { useState, useRef } from "react";

import Item from "./Item";
import Header from "./Header";

import { Container, Divider, IconButton, List, OutlinedInput } from "@mui/material";
import { Add as AddIcon } from "@mui/icons-material";

export default function App() {
	const inputRef = useRef();

	const [data, setData] = useState([
		{ id: 3, name: "Egg", done: false },
		{ id: 2, name: "Bread", done: false },
		{ id: 1, name: "Butter", done: false },
	]);

	const add = name => {
		if (name) {
			const id = data[0] ? data[0].id + 1 : 1;
			setData([{ id, name, done: false }, ...data]);
		}
	};

    const toggle = id => {
        setData(
            data.map(item => {
                if(item.id == id) {
                    item.done = !item.done;
                }

                return item;
            })
        );
    }

	const del = id => {
		setData(data.filter(item => item.id != id));
	};

	return (
		<div>
			<Header />

			<Container
				maxWidth="sm"
				sx={{ mt: 4 }}>
				<form
					onSubmit={e => {
						e.preventDefault();
						add(inputRef.current.value);
						e.currentTarget.reset();
					}}>
					<OutlinedInput
						inputRef={inputRef}
						fullWidth
						endAdornment={
							<IconButton type="submit">
								<AddIcon />
							</IconButton>
						}
					/>
				</form>
				<List>
					{data
						.filter(item => !item.done)
						.map(item => (
							<Item
								key={item.id}
								item={item}
								del={del}
								toggle={toggle}
							/>
						))}
				</List>

				<Divider />

				<List>
					{data
						.filter(item => item.done)
						.map(item => (
							<Item
								key={item.id}
								item={item}
								del={del}
								toggle={toggle}
							/>
						))}
				</List>
			</Container>
		</div>
	);
}
