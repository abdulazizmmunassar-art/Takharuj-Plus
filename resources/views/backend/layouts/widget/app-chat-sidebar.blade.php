@section('sidebar-content')
<!-- app chat user profile left sidebar start -->
<div class="chat-user-profile">
    <header class="chat-user-profile-header text-center border-bottom">
      <span class="chat-profile-close">
        <i class="bx bx-x"></i>
      </span>
      <div class="my-2">
        <div class="avatar">
          <img src="{{asset(Auth::user()->photo)}}" alt="user_avatar" height="100" width="100">
        </div>
         <h5 class="mb-0">{{ Auth::user()->name }}</h5>
        <span>{{ Auth::user()->getMyRole() }}</span>
      </div>
    </header>

  </div>
  <!-- app chat user profile left sidebar ends -->
  <!-- app chat sidebar start -->
  <div class="chat-sidebar card">
    <span class="chat-sidebar-close">
      <i class="bx bx-x"></i>
    </span>
    <div class="chat-sidebar-search">
      <div class="d-flex align-items-center">
        <div class="chat-sidebar-profile-toggle">
          <div class="avatar">
            <img src="{{asset(Auth::user()->photo)}}" alt="user_avatar" height="36" width="36">
          </div>
        </div>
        <fieldset class="form-group position-relative has-icon-left mx-75 mb-0">
          <input type="text" class="form-control round" id="chat-search" placeholder="Search">
          <div class="form-control-position">
            <i class="bx bx-search-alt text-dark"></i>
          </div>
        </fieldset>
      </div>
    </div>
    <div class="chat-sidebar-list-wrapper pt-2" id="chatApp">
    {{--   <h6 class="px-2 pb-25 mb-0">CHANNELS<i class="bx bx-plus float-right cursor-pointer"></i></h6> --}}
    {{--   <ul class="chat-sidebar-list">
        <li>
          <h6 class="mb-0"># المستشارين </h6>
        </li>
        <li>
          <h6 class="mb-0">#الزائرين</h6>
        </li>
      </ul> --}}
      <h6 class="px-2 pt-2 pb-25 mb-0">الدردشة</h6>

        <ul class="chat-sidebar-list messages-list">
        <li>
          <h6 class="mb-0">#  التجار </h6>
        </li>

        <li v-for="chatList in chatLists" @click="chat(chatList)"  v-bind:id="'element_uesr_' + chatList.id" class="" v-if="chatList.user_type=='supplier'">
          <div class="d-flex align-items-center">
            <div class="avatar m-0 mr-50"><img :src="chatList.photo" height="36"
                width="36" alt="sidebar user image">
             {{--  <span class="" v-bind:class="{'avatar-status-online': (chatList.online=='Y'),'avatar-status-offline':(chatList.online!='Y') }"></span> --}}
               <span class="" v-bind:class="{'avatar-status-online': (activeUsers.map(u => u.id).includes(chatList.id)),'avatar-status-offline':(!activeUsers.map(u => u.id).includes(chatList.id)) }"></span>

            </div>
            <div class="chat-sidebar-name" style="display: table-cell;">
              <h6 class="mb-0">
              @{{ chatList.name }} </h6>
                <small class="timestamp" v-if="chatList.created">
                  <timeago :datetime="chatList.created" format="formatTime" :auto-update="30" />

                </small>
            </div>


             <div class="thread-list-status">
            <span class="shadow-sm badge badge-pill badge-primary" v-if="chatList.unseen_msg_cnt !=0"><i class="bx bx-comment-dots"></i> @{{ chatList.unseen_msg_cnt }} </span>
          </div>
          </div>
        </li>

         <li>
          <h6 class="mb-0"># الادارة </h6>
        </li>
        <li v-for="chatList in chatLists" @click="chat(chatList)"  v-bind:id="'element_uesr_' + chatList.id" class="" v-if="chatList.user_type!='supplier' ">
          <div class="d-flex align-items-center">
            <div class="avatar m-0 mr-50"><img :src="chatList.photo" height="36"
                width="36" alt="sidebar user image">
             {{--  <span class="" v-bind:class="{'avatar-status-online': (chatList.online=='Y'),'avatar-status-offline':(chatList.online!='Y') }"></span> --}}
               <span class="" v-bind:class="{'avatar-status-online': (activeUsers.map(u => u.id).includes(chatList.id)),'avatar-status-offline':(!activeUsers.map(u => u.id).includes(chatList.id)) }"></span>

            </div>
            <div class="chat-sidebar-name">
              <h6 class="mb-0">
              @{{ chatList.name }} </h6>
            </div>
             <div class="thread-list-status">
            <span class="shadow-sm badge badge-pill badge-primary" v-if="chatList.unseen_msg_cnt !=0"><i class="bx bx-comment-dots"></i> @{{ chatList.unseen_msg_cnt }} </span>
          </div>
          </div>
        </li>
      </ul>

    </div>
  </div>{{--  --}}
  <!-- app chat sidebar ends -->
@endsection
