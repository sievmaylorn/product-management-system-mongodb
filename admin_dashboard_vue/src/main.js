import { createApp } from 'vue'
import './assets/main.css'
import App from './App.vue'
import router from './router' // 1. Import router

const app = createApp(App)

app.use(router) // 2. Register router

app.mount('#app') // 3. Mount app  