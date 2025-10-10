<body
    class="dcat-admin-body sidebar-mini layout-fixed <?php echo e($configData['body_class'], false); ?> <?php echo e($configData['sidebar_class'], false); ?>

    <?php echo e($configData['navbar_class'] === 'fixed-top' ? 'navbar-fixed-top' : '', false); ?> " >

    <script>
        var Dcat = CreateDcat(<?php echo Dcat\Admin\Admin::jsVariables(); ?>);
    </script>

    <?php echo admin_section(\AdminSection::BODY_INNER_BEFORE); ?>


    <div class="wrapper">
        <?php echo $__env->make('admin::partials.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php echo $__env->make('admin::partials.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="app-content content">
            <div class="content-wrapper" id="<?php echo e($pjaxContainerId, false); ?>" style="top: 0;min-height: 900px;">
                <?php echo $__env->yieldContent('app'); ?>
            </div>
        </div>
    </div>

    <footer class="main-footer pt-1">
        <p class="clearfix blue-grey lighten-2 mb-0 text-center">
            <span class="text-center d-block d-md-inline-block mt-25">
                Powered by
                <a target="_blank" href="https://github.com/jqhph/dcat-admin">Dcat Admin</a>
                <span>&nbsp;路&nbsp;</span>
                v<?php echo e(Dcat\Admin\Admin::VERSION, false); ?>

            </span>

            <button class="btn btn-primary btn-icon scroll-top pull-right" style="position: fixed;bottom: 2%; right: 10px;display: none">
                <i class="feather icon-arrow-up"></i>
            </button>
        </p>
    </footer>

    <?php echo admin_section(\AdminSection::BODY_INNER_AFTER); ?>


    <?php echo Dcat\Admin\Admin::asset()->jsToHtml(); ?>


    <script>Dcat.boot();</script>

    <!-- 订单提示 -->
    <div style=" width: 1px; height: 1px; overflow: hidden; opacity: 0;">
        <audio id="audioID" src=""></audio>
    </div>


    <style>
    .fa-clone{ position: relative; }
    .fa-usd{ position: relative; }
    .fa-adjust{ position: relative; }
    .fa-cc-jcb{ position: relative; }
    .fa-user-md{ position: relative; }
    ._order_dot_number{ width: 18px; height: 18px; line-height: 18px; text-align: center; color: rgb(255,255,255); font-size: 12px; background-color: rgb(255,0,0); border-radius: 50%; position: absolute; right: -90px; top: 0; }
    </style>

    <script src="/vue/js/config.js?v=1.2"></script>
    <script src="//cdn.staticfile.org/axios/0.21.1/axios.min.js"></script>
    <script src="//cdn.staticfile.org/jquery/3.6.1/jquery.min.js"></script>
    <script type="text/javascript">
        var jq=jQuery.noConflict();
    </script>

    <script>
        var firstI = 1
        var firstOrder = {}
        // function timerOrder() {
        //     setTimeout(() => {
        //         firstI--
        //         axios.get(API + '/business/secondContract/list', {
        //             params: {
        //                 pageNum: 1,
        //                 pageSize: 2,
        //             },
        //             headers: {
        //                 'Authorization': HAUTH
        //             }
        //         }).then((res) => {
        //             if (!res || !res.data || res.data.code != 200) {
        //                 return
        //             }

        //             // 第一个订单
        //             if (!firstOrder.id) {
        //                 firstOrder = res.data.rows[0]
        //             }

        //             // 比对第一个订单
        //             if (res.data.rows && res.data.rows.length && firstOrder.id && res.data.rows[0].id != firstOrder.id) {
        //                 // console.log('新订单', this.firstI);
        //                 if (firstI <= 0) {
        //                     // console.log('新订单');
        //                     firstI = 10
        //                     var audio = document.getElementById('audioID')
        //                     audio.src = '/vue/order.mp3';
        //                     audio.play()

        //                     firstOrder = res.data.rows[0]

        //                     // 加红点
        //                     jq('.nav-sidebar .fa-clone').append('<div class="_order_dot_number">1</div>');
        //                 } else {
        //                     // 去除红点
        //                     if (window.location.href.indexOf("second-order") != -1){
        //                         jq('._order_dot_number').remove();
        //                     }
        //                 }
        //             } else {
        //                 firstI = 1
        //                 // 去除红点
        //                 if (window.location.href.indexOf("second-order") != -1){
        //                     jq('._order_dot_number').remove();
        //                 }
        //             }
        //         }).catch((err) => {})
        //         timerOrder()
        //     }, 1000)
        // }
        
        
        function timerOrder() {
            setTimeout(() => {
                firstI--
                axios.get('/hint', {

                }).then((res) => {
                    if (!res || !res.data || res.data.code != 200) {
                        return
                    }
                    
                    
                     //判断 充值  提现  秒合约  实名是否都不等于0
                     if(res.data.recharge != 0 || res.data.withdraw != 0 || res.data.miao != 0 || res.data.shiming != 0){
                            var audio = document.getElementById('audioID')
                            audio.src = '/vue/order.mp3';
                            audio.play()
                     }
                     
                     
                     // 加红点(秒合约)
                    jq('.nav-sidebar .fa-clone').html('<div class="_order_dot_number">'+res.data.miao+'</div>');
                    
                    //充值+提现
                    jq('.nav-sidebar .fa-usd').html('<div class="_order_dot_number">'+(res.data.recharge + res.data.withdraw)+'</div>');
                    
                    // 加红点(充值)
                    jq('.nav-sidebar .fa-adjust').html('<div class="_order_dot_number">'+res.data.recharge+'</div>');
                    
                    // 加红点(提现)
                    jq('.nav-sidebar .fa-cc-jcb').html('<div class="_order_dot_number">'+res.data.withdraw+'</div>');
                    
                    // 加红点(实名)
                    jq('.nav-sidebar .fa-user-md').html('<div class="_order_dot_number">'+res.data.shiming+'</div>');
                     
                    

                    // 第一个订单
                    // if (!firstOrder.id) {
                    //     firstOrder = res.data.rows[0]
                    // }

                    // 比对第一个订单
                    // if (res.data.rows && res.data.rows.length && firstOrder.id && res.data.rows[0].id != firstOrder.id) {
                    //     // console.log('新订单', this.firstI);
                    //     if (firstI <= 0) {
                    //         // console.log('新订单');
                    //         firstI = 10
                    //         var audio = document.getElementById('audioID')
                    //         audio.src = '/vue/order.mp3';
                    //         audio.play()

                    //         firstOrder = res.data.rows[0]

                    //         // 加红点
                    //         jq('.nav-sidebar .fa-clone').append('<div class="_order_dot_number">1</div>');
                    //     } else {
                    //         // 去除红点
                    //         if (window.location.href.indexOf("second-order") != -1){
                    //             jq('._order_dot_number').remove();
                    //         }
                    //     }
                    // } else {
                    //     firstI = 1
                    //     // 去除红点
                    //     if (window.location.href.indexOf("second-order") != -1){
                    //         jq('._order_dot_number').remove();
                    //     }
                    // }
                    
                    
                   
                    
                    
                }).catch((err) => {})
                timerOrder()
            }, 5000)
        }

        jq(function() {
            getHAUTH(() => {
                timerOrder()
            })
        });
    </script>
</body>

</html>
<?php /**PATH /www/wwwroot/admin.coinee-cn.com/vendor/dcat/laravel-admin/src/../resources/views/layouts/vertical.blade.php ENDPATH**/ ?>