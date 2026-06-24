window._ = require('lodash');


import Vue from 'vue'
import $ from 'jquery'
//import axios from 'axios'
//import Pusher from 'pusher-js'
import Echo from 'laravel-echo'



window.Vue = Vue
//window.Pusher = Pusher
window.jQuery = window.$ = $

window.Pusher = require('pusher-js');

window.axios = require('axios');

//window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
//window.axios.defaults.headers.common['X-CSRF-TOKEN'] = window.Laravel.csrfToken;

window.axios.defaults.headers.common = {
  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
  'X-Requested-With': 'XMLHttpRequest'
};

// let token = document.head.querySelector('meta[name="csrf-token"]');

// if (token) {
//     window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
// } else {
//     console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
// }



const { key, cluster } = window.Laravel.pusher



  window.Echo = new Echo({
      authEndpoint :APP_URL+'/broadcasting/auth',
     broadcaster: 'pusher',
     key:key,
     cluster: cluster,
     encrypted: true,
     forceTLS: false,
     disableStats: true,
  })


