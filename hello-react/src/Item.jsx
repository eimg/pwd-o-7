import { IconButton, ListItem, ListItemText } from "@mui/material";

import {
	Delete as DeleteIcon,
	SquareOutlined as DoneIcon,
	Check as UndoIcon,
} from "@mui/icons-material";

export default function Item({ item, del, toggle }) {
	return (
		<ListItem>
			<IconButton
				sx={{ mr: 2 }}
				onClick={() => toggle(item.id)}>
				{item.done ? <UndoIcon color="success" /> : <DoneIcon />}
			</IconButton>

			<ListItemText primary={item.name} />

			<IconButton onClick={() => del(item.id)}>
				<DeleteIcon color="error" />
			</IconButton>
		</ListItem>
	);
}
