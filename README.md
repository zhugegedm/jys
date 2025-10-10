介绍 区块链源码后端总后台源码laravel代码

![图片描述](https://raw.gitcode.com/user-images/assets/7658055/d50c7c7c-b3b1-45ae-8593-e67ac17546fa/1.png)

软件架构 laravel框架搭建源码，使用workerman作为k线系统。使用redis做为缓存技术支持

演示地址：
h5端：
https://jysh5.jiaoys.top
base@gmail.com
123456

pc端：
https://jyspc.jiaoys.top
base@gmail.com
123456

代理端：
https://jysdl.jiaoys.top/admin
998007
123456

总后台端：
https://jysadmin.jiaoys.top/admin
998002
123456

联系我们 客服飞机：@zhugegekaifa

演示地址 客服飞机：https://t.me/cgydgzs

####功能说明 源码简介与安装说明：

开源交易所，基于laravel开发的交易所 | BTC交易所 | ETH交易所 | 交易所 | 交易平台 | 撮合交易引擎。本项目有完整的撮合交易引擎源码、后台管理（后端+前端）、前台（交易页面、活动页面、个人中心等）、安卓APP源码、苹果APP源码、币种钱包RPC源码。开源项目仅供学习参考，请勿用于非法用途。

特色：

1、基于内存撮合引擎，与传统基于数据库撮合更快

2、前后端分离，基于Token的Api授权机制

3、基于laravel服务架构，扩展更容易

4、MySQL、php、Redis多种数据存储方式，只为更快

5、主流币种对接区块链接口齐全，开箱即用

6、冷热钱包分离，两种提现方式，保证安全

7、机器人系统，同步行情，维护深度，防止搬砖

8、交易所设计者提供技术支持，部署+二开无忧

9、支持添加自定义平台币及其他币种

使用教程：

准备mysql数据库，创建名称为“xxxx”的数据库

准备redis缓存数据库

准备阿里云OSS（修改项目中需要配置的地方）

准备nginx，修改配置文件（可选，正式上线需配置）

修改framework代码中的配置文件为准备环境配置参数

打开mysql，导入framework代码中的sql文件夹中xxxxxxx.sql文件，注意，trigger的sql如果报错，需要针对wallet表添加trigger

运行前端vue项目

运行后端vue项目

运行钱包RPC

运行自动交易机器人程序（本部分代码未上传，但不影响）

运行Admin项目（该服务并不依赖其他服务，因此也可只运行此项目，直接查看后台）

核心功能说明（用户端）

注册/登录/实名认证/审核（目前仅支持手机，二次开发可加入邮件，很简单）

Banner/公告/帮助/定制页面（Banner支持PC与APP分开设置，帮助支持各种分类模式）

C2C交易/OTC交易（支持两种模式，项目早期可由平台承担C2C兑换，后期可开放OTC交易）

币币交易（支持限价委托、市价委托，二次开发可加入其它委托模式）

邀请注册/推广合伙人（支持对邀请推广人数、佣金进行以日、周、月的排行统计）

创新实验室（该部分支持功能较多，分项说明。另，APP暂不全部支持该功能）

6-1. 首发抢购活动模式（如发行新交易对时，可对交易对设置一定数量的币种进行抢购）

6-2. 首发分摊活动模式（如发行BTC/USDT交易对之前，官方拿出5BTC做活动，根据用户充值抵押的USDT多少进行均分BTC）

6-3. 控盘抢购模式（如发行ZZZ/USDT交易对之前，ZZZ币种价格为5USDT，官方发行活动价为0.5USDT，则可使用该模式）

6-4. 控盘均摊模式（如6-3，只不过平均分配）

6-5. 活动模式（支持用户抵押一定数量的币种，由官方承诺每月返还一定数量的币种）

红包功能（支持平台及官方发放一定数量币种的红包，此功能适合用户裂变）

用户资产管理、流水管理、委托管理、实名管理等各种基础管理

核心功能说明（管理端）

概要（查看平台运行数据，包含交易额、注册人数、充值等）

会员管理（会员信息管理、会员实名审核、会员实名管理、会员余额管理、会员充值/冻结余额等）

邀请管理（会员邀请信息、会员邀请排行管理）

内容管理（PC广告管理、APP广告管理、公告管理、帮助管理）

财务管理（充值提现管理、财务流水管理、对账管理、币种钱包余额管理）

币币管理（新建交易对、管理交易对、新建交易机器人、设置交易机器人参数、设置行情引擎/交易引擎、撤销所有委托）

活动管理（新建活动、认购、抢购/瓜分管理）

红包管理（平台红包管理、用户红包管理）

系统管理（角色管理、部门管理、用户管理、权限管理、币种管理、RPC管理、版本管理）

保证金管理（此功能设计时考虑到，但实际运营期间未使用到）

系统运行环境：

Centos 6.8

MySQL 5.5.16

Redis-x64-3.2.100

nginx-1.16.0

Vue

展示界面

![3308F75D82008E215782B53A02616F7E.jpg](https://raw.gitcode.com/user-images/assets/7658055/2027b668-a8b7-4d08-aa80-776d321ce09d/3308F75D82008E215782B53A02616F7E.jpg '3308F75D82008E215782B53A02616F7E.jpg')![16A0E7A74CA5A098F7C98AB21D978DB2.jpg](https://raw.gitcode.com/user-images/assets/7658055/01a95682-d8f4-42a7-a6fa-becbdedd8981/16A0E7A74CA5A098F7C98AB21D978DB2.jpg '16A0E7A74CA5A098F7C98AB21D978DB2.jpg')![63ADB67C9EF24DE57AC7B14F12AB169A.jpg](https://raw.gitcode.com/user-images/assets/7658055/ca2880a9-9d2b-49ec-8b7a-e15ad8506f4c/63ADB67C9EF24DE57AC7B14F12AB169A.jpg '63ADB67C9EF24DE57AC7B14F12AB169A.jpg')![734568EB3C02A5EED46F08A62E250B7E.jpg](https://raw.gitcode.com/user-images/assets/7658055/703e2ef3-4ed9-446a-824b-07346bd501f3/734568EB3C02A5EED46F08A62E250B7E.jpg '734568EB3C02A5EED46F08A62E250B7E.jpg')![BE2465731B4F7644849D10E4525C1DA2.jpg](https://raw.gitcode.com/user-images/assets/7658055/a17f68e7-8c21-4fa6-a36a-edc805b8b880/BE2465731B4F7644849D10E4525C1DA2.jpg 'BE2465731B4F7644849D10E4525C1DA2.jpg')![D4E627864499DF6999D9592225D74D85.jpg](https://raw.gitcode.com/user-images/assets/7658055/ad4b735e-f0a2-4b50-a4c3-db14cbe267bd/D4E627864499DF6999D9592225D74D85.jpg 'D4E627864499DF6999D9592225D74D85.jpg')![90D4733027DFF2D24AF52DD6605FEF0C.jpg](https://raw.gitcode.com/user-images/assets/7658055/0d6b8f56-c703-48f0-9238-f0031e85f235/90D4733027DFF2D24AF52DD6605FEF0C.jpg '90D4733027DFF2D24AF52DD6605FEF0C.jpg')![DA4CB3429F1CC9F792BC99F70D94AD22.jpg](https://raw.gitcode.com/user-images/assets/7658055/03c85f9f-65bb-488f-82b7-7caa55fed169/DA4CB3429F1CC9F792BC99F70D94AD22.jpg 'DA4CB3429F1CC9F792BC99F70D94AD22.jpg')
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/2dfaf341-011f-47a5-a3f6-157900c83fa8/9.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/60bb56ea-4f67-4476-8eeb-0aedf52d8acc/10.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/e5cbb59d-ce6e-49a8-b8f4-aa5abe2d9284/11.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/887f0dc3-57a1-4412-ad2f-6fd45f46e98b/12.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/8631e432-1648-4950-8834-1baad761074b/13.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/64d8538a-66b6-40c4-a9c0-04c3db57e3d5/14.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/b638742e-4525-4b9a-847a-f30877d265c8/15.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/8c367112-c30d-4e5d-95c8-13f681eee464/16.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/bd05c597-489e-4ebc-8429-f4ae6c1cf2ef/17.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/6efa5685-f29c-4ce6-9d32-09b4d112ff64/19.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/7c85f645-64a6-458a-9102-ad74e9530c81/18.png)
![图片描述](https://raw.gitcode.com/user-images/assets/7658055/90b5da36-6c79-4870-ad3a-262fb59920f9/20.png)
 
