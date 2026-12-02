'use strict';

/**
 * Servidor WebSocket — Zoonóticas
 * Retransmite eventos de progreso de Redis pub/sub a los clientes socket.io.
 * Canal Redis: "job_progress"
 * Evento socket.io enviado al cliente: "progress"
 */

const { Server } = require('socket.io');
const Redis      = require('ioredis');

const WS_PORT    = parseInt(process.env.WS_PORT    || '3001', 10);
const REDIS_HOST = process.env.REDIS_HOST          || 'redis-zoonoticas';
const REDIS_PORT = parseInt(process.env.REDIS_PORT || '6379', 10);

// Dos conexiones Redis separadas: una para pub/sub, otra para lecturas normales
const redisSub = new Redis({ host: REDIS_HOST, port: REDIS_PORT, lazyConnect: true });
const redisDb  = new Redis({ host: REDIS_HOST, port: REDIS_PORT, lazyConnect: true });

const io = new Server(WS_PORT, {
    cors: { origin: '*', methods: ['GET', 'POST'] },
    transports: ['websocket', 'polling'],
});

console.log(`[ws] Servidor escuchando en :${WS_PORT}`);

// Suscripción al canal de progreso
redisSub.connect().then(() => {
    redisSub.subscribe('job_progress', (err) => {
        if (err) console.error('[ws] Error al suscribir a job_progress:', err.message);
        else     console.log('[ws] Suscrito al canal Redis: job_progress');
    });
}).catch(err => console.error('[ws] Error conectando Redis sub:', err.message));

redisDb.connect().catch(err => console.error('[ws] Error conectando Redis db:', err.message));

// Cuando llega un mensaje del worker se emite a la sala del job
redisSub.on('message', (channel, message) => {
    try {
        const data  = JSON.parse(message);
        const jobId = data.job_id;
        if (jobId) {
            io.to(`job:${jobId}`).emit('progress', data);
        }
    } catch (e) {
        console.error('[ws] Mensaje malformado:', e.message);
    }
});

// Conexiones socket.io
io.on('connection', (socket) => {
    console.log(`[ws] + Cliente: ${socket.id}`);

    /**
     * El cliente emite "subscribe" con { job_id: "uuid" }
     * Lo unimos a la sala "job:<uuid>" y le enviamos el estado actual.
     */
    socket.on('subscribe', async ({ job_id } = {}) => {
        if (!job_id || !/^[0-9a-f-]{36}$/i.test(job_id)) return;

        socket.join(`job:${job_id}`);
        console.log(`[ws] ${socket.id} -> job:${job_id}`);

        // Enviar estado inmediato desde Redis
        try {
            const state = await redisDb.hgetall(`job:${job_id}`);
            if (state && Object.keys(state).length > 0) {
                socket.emit('progress', { ...state, job_id });
            }
        } catch (e) {
            console.error('[ws] Error leyendo estado:', e.message);
        }
    });

    socket.on('disconnect', () => {
        console.log(`[ws] - Cliente: ${socket.id}`);
    });
});

// Manejo de señales para cierre limpio
process.on('SIGTERM', () => {
    console.log('[ws] SIGTERM recibido. Cerrando...');
    io.close();
    redisSub.disconnect();
    redisDb.disconnect();
    process.exit(0);
});
