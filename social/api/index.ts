import express from "express";

const app = express();

app.use(express.json());
app.use(express.urlencoded());

app.get("/", async (req, res) => {
    res.json({ msg: "Social API", status: "Running..." });
});

app.get("/users", async (req, res) => {
    res.json({ msg: "User List" });
});

app.get("/users/:id", async (req, res) => {
    const id = req.params.id;

	res.json({ msg: `User ${id}` });
});

app.post("/users", async (req, res) => {
    const name = req.body?.name;
    if(!name) {
        return res.status(400).json({
            msg: "name is required"
        });
    }

    res.json({ name });
});

app.listen(4000, () => {
    console.log("Social API running at 4000...");
});
