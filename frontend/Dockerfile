# ============================================================
# Tahap 1 — BUILD (Node.js)
# Membangun aplikasi Vue menjadi berkas statis di folder dist/.
# Versi dikunci sampai patch, varian alpine yang kecil.
# ============================================================
FROM node:20.20.2-alpine AS build

WORKDIR /app

# Alamat API saat build; di dalam Compose memakai path relatif /api
# yang diteruskan Nginx ke service backend.
ARG VITE_API_URL=/api
ENV VITE_API_URL=$VITE_API_URL

# Lapisan cache dependensi
COPY package.json package-lock.json ./
RUN npm ci

# Salin kode lalu build
COPY . .
RUN npm run build

# ============================================================
# Tahap 2 — SERVE (Nginx tanpa hak root)
# Memakai varian unprivileged resmi dari NGINX, yang sejak awal
# berjalan sebagai pengguna biasa (uid 101) dan mendengarkan
# pada port 8080 karena port di bawah 1024 butuh hak root.
# Image akhir TIDAK memuat node_modules maupun toolchain Node.
# ============================================================
FROM nginxinc/nginx-unprivileged:1.31.7-alpine AS serve

# Sebagian paket sistem sudah memiliki perbaikan di repositori Alpine
# namun belum ikut terbangun ke dalam image dasar. Paket tersebut
# dinaikkan di sini dan hak akses diturunkan kembali pada baris USER
# di bagian akhir berkas ini.
USER root
RUN apk --no-cache upgrade

# Konfigurasi Nginx (SPA fallback + proxy /api ke backend)
COPY nginx.conf /etc/nginx/conf.d/default.conf

# Hasil build dari tahap sebelumnya
COPY --from=build /app/dist /usr/share/nginx/html

EXPOSE 8080

# Ditulis eksplisit agar terlihat jelas bahwa container
# tidak berjalan sebagai root.
USER nginx
