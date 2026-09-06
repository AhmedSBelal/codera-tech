<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $direction }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $app_name }} - {{ $direction === 'rtl' ? 'نسخ احتياطي ناجح' : 'Backup Successful' }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: {{ $direction === 'rtl' ? 'Tahoma, Arial, sans-serif' : 'Segoe UI, Tahoma, Geneva, Verdana, sans-serif' }}; color: #333;">

    <table role="presentation" style="width: 100%; border-collapse: collapse; background-color: #f4f6f9;">
        <tr>
            <td style="padding: 30px 15px;">
                
                <!-- Main Container -->
                <table role="presentation" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-collapse: collapse;" width="100%">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #2c3e50; padding: 25px 30px; text-align: center;">
                            <h1 style="margin: 0; font-size: 24px; color: #ffffff; font-weight: bold;">
                                <span dir="ltr" style="unicode-bidi: isolate; display: inline-block;">{{ $app_name }}</span>
                            </h1>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            
                            <!-- Success Icon -->
                            <div style="text-align: center; font-size: 50px; margin-bottom: 20px;">✅</div>
                            
                            @if($direction === 'rtl')
                                <!-- Arabic Content -->
                                <h2 style="text-align: center; margin: 0 0 15px 0; font-size: 22px; color: #2c3e50;">
                                    تم إنشاء نسخة احتياطية جديدة بنجاح لـ
                                    <span dir="ltr" style="unicode-bidi: isolate; display: inline-block; font-weight: bold;">{{ $app_name }}</span>
                                </h2>
                                
                                <p style="text-align: center; color: #666; font-size: 15px; line-height: 1.6; margin: 0 0 30px 0;">
                                    أخبار عظيمة! تم إنشاء نسخة احتياطية جديدة لـ
                                    <span dir="ltr" style="unicode-bidi: isolate; display: inline-block;">{{ $app_name }}</span>
                                    بنجاح على القرص
                                    <span dir="ltr" style="unicode-bidi: isolate; display: inline-block;">{{ $disk_name }}</span>.
                                </p>
                            @else
                                <!-- English Content -->
                                <h2 style="text-align: center; margin: 0 0 15px 0; font-size: 22px; color: #2c3e50;">
                                    A new backup has been successfully created for
                                    <span dir="ltr" style="unicode-bidi: isolate; display: inline-block; font-weight: bold;">{{ $app_name }}</span>
                                </h2>
                                
                                <p style="text-align: center; color: #666; font-size: 15px; line-height: 1.6; margin: 0 0 30px 0;">
                                    Great news! A new backup for
                                    <span dir="ltr" style="unicode-bidi: isolate; display: inline-block;">{{ $app_name }}</span>
                                    was successfully created on the
                                    <span dir="ltr" style="unicode-bidi: isolate; display: inline-block;">{{ $disk_name }}</span>
                                    disk.
                                </p>
                            @endif

                            <!-- Info Table -->
                            <table role="presentation" style="width: 100%; border-collapse: collapse; margin-top: 20px; border: 1px solid #e0e0e0; border-radius: 6px; overflow: hidden;">
                                @foreach($properties as $name => $value)
                                <tr>
                                    <th style="padding: 14px 18px; background-color: #f8f9fa; color: #555; font-weight: 600; text-align: {{ $direction === 'rtl' ? 'right' : 'left' }}; border-bottom: 1px solid #e0e0e0; width: 45%; font-size: 14px;">
                                        {{ $name }}
                                    </th>
                                    <td style="padding: 14px 18px; color: #333; text-align: {{ $direction === 'rtl' ? 'right' : 'left' }}; border-bottom: 1px solid #e0e0e0; font-size: 14px;">
                                        <span dir="ltr" style="unicode-bidi: isolate; display: inline-block;">{{ $value }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="text-align: center; padding: 20px 30px; font-size: 12px; color: #888; background-color: #f8f9fa; border-top: 1px solid #e0e0e0;">
                            &copy; {{ date('Y') }}
                            <span dir="ltr" style="unicode-bidi: isolate; display: inline-block;">{{ $app_name }}</span>.
                            {{ $direction === 'rtl' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.' }}
                        </td>
                    </tr>

                </table>
                <!-- End Main Container -->

            </td>
        </tr>
    </table>

</body>
</html>