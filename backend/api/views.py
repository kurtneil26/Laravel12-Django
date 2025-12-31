from rest_framework import viewsets, status
from rest_framework.parsers import JSONParser, MultiPartParser, FormParser
from rest_framework.response import Response
from rest_framework.decorators import action
from django.contrib.auth.hashers import check_password



# Create your views here.
from .models import (
    Users, ResortRooms, Amenities, Reservations, Payments, Reviews)


from .serializers import (
    UserSerializer, ResortRoomSerializer, AmenitySerializer,
    ReservationSerializer, PaymentSerializer, ReviewSerializer)


class UserViewSet(viewsets.ModelViewSet):
    queryset = Users.objects.all()
    serializer_class = UserSerializer
    parser_classes = (MultiPartParser, FormParser, JSONParser)


    def create(self, request):
        serializer = self.get_serializer(data=request.data)
        
        if serializer.is_valid():
            serializer.save()
            return Response(
                {
                    'message': 'Admin Account created successfully',
                    'data': serializer.data
                }, 
                status=status.HTTP_201_CREATED
            )
        
        return Response(
            {
                'message': 'Validation failed',
                'errors': serializer.errors
            },
            status=status.HTTP_400_BAD_REQUEST
        )
    
    @action(detail=False, methods=['POST'])
    def verify_password(self, request):
        user_id = request.data.get('user_id')
        password = request.data.get('password')
        
        if not user_id or not password:
            return Response(
                {'valid': False, 'message': 'Missing user_id or password'},
                status=status.HTTP_400_BAD_REQUEST
            )
        
        try:
            user = Users.objects.get(id=user_id)
            is_valid = check_password(password, user.Password)
            
            return Response({'valid': is_valid})
        except Users.DoesNotExist:
            return Response(
                {'valid': False, 'message': 'User not found'},
                status=status.HTTP_404_NOT_FOUND
            )
class ResortRoomViewSet(viewsets.ModelViewSet):
    queryset = ResortRooms.objects.all()
    serializer_class = ResortRoomSerializer
    parser_classes = (MultiPartParser, FormParser, JSONParser)


    def create(self, request):
        serializer = self.get_serializer(data=request.data)
        
        if serializer.is_valid():
            serializer.save()
            return Response(
                {
                    'message': 'Room created successfully',
                    'data': serializer.data
                }, 
                status=status.HTTP_201_CREATED
            )
        
        return Response(
            {
                'message': 'Validation failed',
                'errors': serializer.errors
            },
            status=status.HTTP_400_BAD_REQUEST
        )

class AmenityViewSet(viewsets.ModelViewSet):
    queryset = Amenities.objects.all()
    serializer_class = AmenitySerializer
    parser_classes = (MultiPartParser, FormParser, JSONParser)



class ReservationViewSet(viewsets.ModelViewSet):
    queryset = Reservations.objects.all()
    serializer_class = ReservationSerializer
    parser_classes = (MultiPartParser, FormParser, JSONParser)



class PaymentViewSet(viewsets.ModelViewSet):
    queryset = Payments.objects.all()
    serializer_class = PaymentSerializer
    parser_classes = (MultiPartParser, FormParser, JSONParser)



class ReviewViewSet(viewsets.ModelViewSet):
    queryset = Reviews.objects.all()
    serializer_class = ReviewSerializer
    parser_classes = (MultiPartParser, FormParser, JSONParser)
