<template>
  <li class="dropdown dropdown-notification notifications-id nav-item">
     <a class="nav-link nav-link-label" href="#" data-toggle="dropdown">
        <i class="ficon bx bx-bell bx-tada bx-flip-horizontal"></i>
         <span class="badge badge-pill badge-danger badge-up" :class="{ 'hide-count': !hasUnread }" :data-count="total">{{ total }}</span>
       </a>
    <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
        <li class="dropdown-menu-header">
            <div class="dropdown-header px-1 py-75 d-flex justify-content-between"><span class="notification-title">{{ total }} {{ trans('lang.newNotification') }}</span>

               <span class="text-bold-400 cursor-pointer markallread" v-show="hasUnread"><a href="#" @click.prevent="markAllRead">{{ trans('lang.MarkallRead') }}</a></span>


            </div>
        </li>
         <li class="scrollable-container media-list">
                 <notification v-for="notification in notifications"
                      :key="notification.id"
                      :notification="notification"
                      @read="markAsRead(notification)"

        />


           </li>
             <li v-if="!hasUnread" class="notification">
              {{ trans('lang.nounreadnotification') }}
            </li>
        <li class="dropdown-menu-footer" v-if="hasUnread"><a class="dropdown-item p-50 text-primary justify-content-center" href="javascript:void(0)"  @click.prevent="fetch(null)">  {{ trans('lang.Read_all_notifications') }}  </a></li>


      </ul>
 </li>

</template>

<script>
import $ from 'jquery'
import axios from 'axios'
import Notification from './Notification'

  var enable_Notifcation=false;
  if (EnableNotifcation!=undefined) {
    enable_Notifcation=EnableNotifcation;
  }


export default {
  components: { Notification },

  data: () => ({
    total: 0,
    notifications: [],
    notificationtypelist:window.Laravel.notificationtype1,
     alart: new Audio(APP_URL+"/public/sounds/alert-notifcation.mp3"),
  }),

  computed: {
    hasUnread () {
      return this.total > 0
    }
  },

  mounted () {
        if (enable_Notifcation) {
    this.fetch()
   //console.log('int');
    if (window.Echo) {
      this.listen()
    }

    this.initDropdown()

  }
  },

  methods: {
    /**
     * Fetch notifications.
     *
     * @param {Number} limit
     */
    fetch (limit = 5) {
      axios.get(APP_URL+'/get-notifications/1/type', { params: { limit } })
        .then(({ data: { total, notifications } }) => {

          this.total = total
          this.notifications = notifications.map(({ id, data, created }) => {
             var d = new Date(created)

            return {
              id: id,
              title: data.title,
              body: data.body,
              created: d.toLocaleString(),
              action_url: data.action_url
            }
          })
        })
    },

    /**
     * Mark the given notification as read.
     *
     * @param {Object} notification
     */
    markAsRead ({ id }) {
      const index = this.notifications.findIndex(n => n.id === id)

      if (index > -1) {
        this.total--
        this.notifications.splice(index, 1)
        axios.patch(APP_URL+`/notifications/${id}/read`)
      }

    },

    /**
     * Mark all notifications as read.
     */
    markAllRead () {
      this.total = 0
      this.notifications = []

      axios.post(APP_URL+'/notifications/1/mark-all-read')
    },

    /**
     * Listen for Echo push notifications.
     */
    listen () {

      const self=this;
      window.Echo.private(`App.Models.User.${window.Laravel.user.id}`)
        .notification(notification => {
           if (self.notificationtypelist.includes(notification.type)) {
             this.total++
              this.notifications.unshift(notification)
               return this.alart.play()

             }
        })
        .listen('NotificationRead', ({ notificationId }) => {
          this.total--

          const index = this.notifications.findIndex(n => n.id === notificationId)
          if (index > -1) {
            this.notifications.splice(index, 1)
          }
        })
        .listen('NotificationReadAll', (e) => {
           console.log(e);
          this.total = 0
          this.notifications = []
        })

    },

    /**
     * Initialize the notifications dropdown.
     */
    initDropdown () {
      const dropdown = $(this.$refs.dropdown)

      $(document).on('click', (e) => {
        if (!dropdown.is(e.target) && dropdown.has(e.target).length === 0 &&
          !$(e.target).parent().hasClass('notification-mark-read')) {
          dropdown.removeClass('open')
        }
      })
    },

    /**
     * Toggle the notifications dropdown.
     */
    toggleDropdown () {
      $(this.$refs.dropdown).toggleClass('open')
    }
  }
}
</script>
