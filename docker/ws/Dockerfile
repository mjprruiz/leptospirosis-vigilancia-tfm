FROM node:20-alpine

WORKDIR /app

# Copiar dependencias primero para aprovechar cache de Docker
COPY package.json ./
RUN npm install --omit=dev

# Copiar código del servidor
COPY server.js ./

EXPOSE 3001

CMD ["node", "server.js"]
