export default {
  server: {
    proxy: {
      '/get_data.php': {
        target: 'http://localhost/kelompok1-app',
        changeOrigin: true,
        secure: false,
      },
      '/auth.php': {
        target: 'http://localhost/kelompok1-app',
        changeOrigin: true,
        secure: false,
      },
      '/usulan.php': {
        target: 'http://localhost/kelompok1-app',
        changeOrigin: true,
        secure: false,
      },
      '/login.php': {
        target: 'http://localhost/kelompok1-app',
        changeOrigin: true,
        secure: false,
      },
      '/kelola.php': {
        target: 'http://localhost/kelompok1-app',
        changeOrigin: true,
        secure: false,
      },
      '/image': {
        target: 'http://localhost/kelompok1-app',
        changeOrigin: true,
        secure: false,
      },
    },
  },
};
