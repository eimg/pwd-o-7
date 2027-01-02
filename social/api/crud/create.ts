import { prisma } from "../lib/prisma";

async function create() {
    const user = await prisma.user.create({
        data: {
            name: "Alice",
            username: "alice",
            password: "password",
        }
    });

    console.log(user);
}

create();
