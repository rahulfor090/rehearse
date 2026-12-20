@extends('layouts.admin')
@section('title', 'Video')
@section('content')
<div class="row">

<div class="borderwhite">
    <div class="bordergrey">
        <div class="regular-black_head"> 
            <span><i class="fa fa-video-camera"></i> Videos & Transaction Management</span>
            <span style="font-size: 13px; font-weight: 600; color: #64748b;">
                Showing {{ $videosdatas->firstItem() ?: 0 }} - {{ $videosdatas->lastItem() ?: 0 }} of {{ $videosdatas->total() }} videos
            </span>
        </div>

        <div class="col-md-12">
            <form method="GET" action="{{ route('admin.videos') }}" class="form-inline" style="background: #ffffff; padding: 16px 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 24px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <div class="form-group" style="margin: 0;">
                    <label style="margin-right: 8px; font-size: 13px; font-weight: 600; color: #475569;">Search:</label>
                    <input type="text" name="search" class="form-control" placeholder="Search by name, company, title..." value="{{ Request::get('search') }}" style="min-width: 260px;">
                </div>
                <div class="form-group" style="margin: 0;">
                    <label style="margin-right: 8px; font-size: 13px; font-weight: 600; color: #475569;">Type:</label>
                    <select name="type" class="form-control" style="min-width: 170px;">
                        <option value="">All Transactions</option>
                        <option value="coupon" {{ Request::get('type') == 'coupon' ? 'selected' : '' }}>Coupon Only</option>
                        <option value="paid" {{ Request::get('type') == 'paid' ? 'selected' : '' }}>Paid Only</option>
                    </select>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                    <a href="{{ route('admin.videos') }}" class="btn-outline-primary"><i class="fa fa-undo"></i> Reset</a>
                </div>
            </form>

                            <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                  <tr>
                                    <th>S.no</th>
                                    <th>Date of transaction</th>
                                    <th>Uploaded on</th>
                                    <th>User's Name</th>
                                    <th>User's Company</th>
                                    <th>Video Title</th>
                                    <th>Payment/Coupon</th>
                                    <th>Amount</th>
                                    <th>Payment Status</th>
                                    <th class="actionblock">Action</th>
                                  </tr>
                                </thead>
                                <tbody>
                                 @foreach ($videosdatas as $key => $videosdata)
                                    <?php
                                    $matchedPayment = null;
                                    foreach($data['payment'] as $payment) {
                                        if($videosdata->id == $payment['videoId']) {
                                            $matchedPayment = $payment;
                                            break;
                                        }
                                    }
                                    $matchedCoupon = null;
                                    foreach($data['couponCode'] as $coupon) {
                                        if($videosdata->id == $coupon['videoId']) {
                                            $matchedCoupon = $coupon;
                                            break;
                                        }
                                    }
                                    ?>
                                    <tr>
                                        <td>{{ ($videosdatas->currentpage()-1) * $videosdatas->perpage() + $key + 1 }}</td>
                                        <td>
                                            @if($matchedCoupon)
                                                {{ date("jS F, Y", strtotime($matchedCoupon['created_at'])) }}
                                            @elseif($matchedPayment)
                                                {{ date("jS F, Y", strtotime($matchedPayment['created_at'])) }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            {{ $videosdata->created_at ? date("jS F, Y", strtotime($videosdata->created_at)) : 'N/A' }}
                                        </td>
                                        <td>{{$videosdata->name}} {{$videosdata->last_name}}</td>
                                        <td>{{$videosdata->company}}</td>
                                        <td>
                                            <?php
                                                $string = $videosdata->title;
                                                if (strlen($string) >50) {
                                                    $stringCut = substr($string, 0, 50);
                                                    $endPoint = strrpos($stringCut, ' ');
                                                    $string = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
                                                    $string .= '....';
                                                }
                                                echo $string;
                                            ?>
                                            <?php 
                                                $assignedMentors = \App\VideoReview::where("video_id", $videosdata->id)->get();
                                            ?>
                                            @foreach($assignedMentors as $assignedMentor)
                                                <?php 
                                                    $mentorInfo = $assignedMentor->User()->first(); 
                                                ?>
                                                @if($mentorInfo)
                                                    <?php $reviewStatus = $videosdata->getMentorReviewStatus($mentorInfo->id); ?>
                                                    <div style="font-size: 11px; margin-top: 4px;">
                                                        <strong>Mentor:</strong> {{$mentorInfo->name}} {{$mentorInfo->last_name}}
                                                        @if($reviewStatus == 'submitted')
                                                            <span class="badge" style="background-color: #28a745; color: white; font-size: 9px; padding: 2px 5px;"><i class="fa fa-check"></i> Submitted</span>
                                                        @elseif($reviewStatus == 'draft')
                                                            <span class="badge" style="background-color: #ffc107; color: black; font-size: 9px; padding: 2px 5px;"><i class="fa fa-pencil"></i> Draft</span>
                                                        @else
                                                            <span class="badge" style="background-color: #6c757d; color: white; font-size: 9px; padding: 2px 5px;"><i class="fa fa-clock-o"></i> Not Reviewed</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            @if($matchedCoupon)
                                                {{ $matchedCoupon['code'] }}
                                            @elseif($matchedPayment)
                                                {{ $matchedPayment['razor_payment_id'] }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            @if($matchedCoupon)
                                                N/A
                                            @elseif($matchedPayment)
                                                {{ $matchedPayment['amount'] }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            @if($matchedCoupon)
                                                N/A
                                            @elseif($matchedPayment)
                                                {{ $matchedPayment['status'] }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.video.show',$videosdata->id) }}" class="mb10 btn btn-primary"> <i class="fa fa-eye">&nbsp;</i></a>
                                            {{ Form::open(['method' => 'DELETE','route' => ['admin.video.delete', $videosdata->id],'class'=>'form-btns itfdeletefrm']) }}
                                                {{ Form::hidden('id', $videosdata->id) }}
                                                {!! Form::button('<i class="fa fa-trash"></i>', ['class' => 'btn btn-danger','type'=>'submit']) !!}
                                            {{ Form::close() }}
                                        </td>
                                    </tr>
                                @endforeach 
                                </tbody>
                              </table>
                            </div>
                              <div class="clearfix"></div>

                        </div>
                        
                        <div class="mb10">
                            <nav aria-label="...">
                                <?php echo $videosdatas->appends(Request::except('page'))->render(); ?>
                            </nav>
                         </div>
                         <div class="clearfix"></div>
                    </div>
                </div>
   
</div>

@stop