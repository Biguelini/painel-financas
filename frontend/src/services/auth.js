import api from "./api";

export async function login(email, password) {
	const { data } = await api.post("/login", { email, password });
	localStorage.setItem("token", data.token);
	localStorage.setItem("user", JSON.stringify(data.user));
	return data;
}

export async function register(payload) {
	const { data } = await api.post("/register", payload);
	localStorage.setItem("token", data.token);
	localStorage.setItem("user", JSON.stringify(data.user));
	return data;
}

export function logout() {
	localStorage.removeItem("token");
	localStorage.removeItem("user");
}
